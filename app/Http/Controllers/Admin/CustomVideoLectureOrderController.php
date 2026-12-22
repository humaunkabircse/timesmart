<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\Purchase;
use App\Models\User;
use App\Models\VideoLecture;
use App\Models\VideoLectureVersion;
use App\Services\SmsService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class CustomVideoLectureOrderController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:create video lecture order', only: [
                'create',
                'store',
                'getLectureDetails',
                'getLastPurchaseByPhone',
            ]),
        ];
    }

    /**
     * Show the custom video lecture order form.
     */
    public function create()
    {
        $videoLectures = VideoLecture::where('is_active', true)
            ->with(['activeLectureSubjects' => function ($query) {
                $query->with(['subject', 'activeVersions']);
            }])
            ->orderBy('order')
            ->orderBy('title')
            ->get();

        $divisions = Division::active()->ordered()->get();

        return view('admin.custom-video-lecture-order.create', compact('videoLectures', 'divisions'));
    }

    /**
     * Get video lecture subjects and versions for AJAX.
     */
    public function getLectureDetails(Request $request)
    {
        $lectureId = $request->input('video_lecture_id');

        if (!$lectureId) {
            return response()->json(['error' => 'Video lecture ID is required'], 400);
        }

        $lecture = VideoLecture::with(['activeLectureSubjects.subject', 'activeLectureSubjects.activeVersions'])
            ->where('is_active', true)
            ->find($lectureId);

        if (!$lecture) {
            return response()->json(['error' => 'Video lecture not found'], 404);
        }

        $subjects = [];

        foreach ($lecture->activeLectureSubjects as $lectureSubject) {
            $activeVersions = $lectureSubject->activeVersions->filter(fn ($v) => $v->is_active);

            if ($activeVersions->isEmpty()) {
                continue;
            }

            $subject = $lectureSubject->subject;
            $subjectName = $subject
                ? trim(($subject->code ? $subject->code . ' - ' : '') . $subject->name)
                : 'Subject';

            $versions = $activeVersions->map(function ($version) {
                return [
                    'id' => $version->id,
                    'version_type' => $version->version_type,
                    'version_label' => $version->version_type === 'ongoing' ? 'Ongoing' : 'Completed',
                    'price' => (float) $version->price,
                ];
            })->values();

            $subjects[] = [
                'id' => $lectureSubject->id,
                'subject_id' => $subject?->id,
                'name' => $subjectName,
                'versions' => $versions,
            ];
        }

        return response()->json([
            'lecture' => [
                'id' => $lecture->id,
                'title' => $lecture->title,
            ],
            'subjects' => $subjects,
        ]);
    }

    /**
     * Store custom video lecture order.
     */
    public function store(Request $request)
    {
        $existingUser = User::where('phone', $request->billing_phone)->first();

        $validationRules = [
            'billing_name' => 'required|string|max:255',
            'billing_phone' => 'required|string|regex:/^01[3-9]\d{8}$/',
            'billing_street' => 'required|string|max:255',
            'billing_division_id' => 'required|exists:divisions,id',
            'billing_district_id' => 'required|exists:districts,id',
            'billing_thana_id' => 'required|exists:thanas,id',
            'billing_post' => 'nullable|string|max:20',
            'additional_note' => 'nullable|string',
            'video_lecture_id' => 'required|exists:video_lectures,id',
            'selected_versions' => 'required|array|min:1',
            'selected_versions.*.version_id' => 'required|exists:video_lecture_versions,id',
            'selected_versions.*.price' => 'required|numeric|min:0',
            'discount_amount' => 'required|numeric|min:0',
            'payment_amount' => 'required|numeric|min:0',
        ];

        if ($existingUser) {
            if ($request->billing_email && $request->billing_email !== $existingUser->email) {
                $validationRules['billing_email'] = 'nullable|email|max:255|unique:users,email';
            } else {
                $validationRules['billing_email'] = 'nullable|email|max:255';
            }
        } else {
            $validationRules['billing_email'] = 'nullable|email|max:255|unique:users,email';
        }

        $validated = $request->validate($validationRules);

        try {
            DB::beginTransaction();

            $lecture = VideoLecture::findOrFail($validated['video_lecture_id']);

            $user = $existingUser;
            $tempPassword = null;

            if (!$user) {
                $autoPassword = random_int(100000, 999999);
                $user = User::create([
                    'name' => $validated['billing_name'],
                    'email' => $validated['billing_email'] ?? null,
                    'phone' => $validated['billing_phone'],
                    'password' => Hash::make($autoPassword),
                    'role' => 'student',
                ]);
                $tempPassword = $autoPassword;
            } else {
                $updateData = ['name' => $validated['billing_name']];
                if (isset($validated['billing_email']) && $validated['billing_email'] !== $user->email) {
                    $updateData['email'] = $validated['billing_email'];
                }
                $user->update($updateData);
                $tempPassword = 'use previous password';
            }

            $subtotal = 0;
            $items = [];

            foreach ($validated['selected_versions'] as $versionItem) {
                $version = VideoLectureVersion::with(['lectureSubject.subject', 'lectureSubject.videoLecture'])
                    ->findOrFail($versionItem['version_id']);

                $lectureSubject = $version->lectureSubject;
                if (!$lectureSubject || (int) $lectureSubject->video_lecture_id !== (int) $lecture->id) {
                    throw new \InvalidArgumentException('Selected version does not belong to the chosen video lecture.');
                }

                $subject = $lectureSubject->subject;
                $subjectName = $subject
                    ? trim(($subject->code ? $subject->code . ' - ' : '') . $subject->name)
                    : 'Subject';
                $versionLabel = $version->version_type === 'ongoing' ? 'Ongoing' : 'Completed';
                $itemTitle = $lecture->title . ' — ' . $subjectName . ' (' . $versionLabel . ')';

                $price = (float) $versionItem['price'];
                $quantity = 1;
                $itemTotal = $price * $quantity;
                $subtotal += $itemTotal;

                $items[] = [
                    'item_type' => 'video-lecture-version',
                    'item_id' => $version->id,
                    'item_title' => $itemTitle,
                    'type' => 'video-lecture-version',
                    'id' => $version->id,
                    'name' => $itemTitle,
                    'price' => $price,
                    'quantity' => $quantity,
                    'total' => $itemTotal,
                    'metadata' => [
                        'version_id' => $version->id,
                        'version_type' => $version->version_type,
                        'drive_link' => $version->drive_link,
                        'price' => $price,
                        'video_lecture_id' => $lecture->id,
                        'video_lecture_title' => $lecture->title,
                        'subject_id' => $subject?->id,
                        'subject_name' => $subjectName,
                        'lecture_subject_id' => $lectureSubject->id,
                    ],
                ];
            }

            $discountAmount = (float) $validated['discount_amount'];
            $paymentAmount = (float) $validated['payment_amount'];

            if ($tempPassword && $tempPassword !== 'use previous password') {
                $items[0]['metadata']['_user_temp_password'] = $tempPassword;
            }

            $purchase = Purchase::create([
                'user_id' => $user->id,
                'item_type' => 'video_lecture',
                'item_id' => $lecture->id,
                'item_title' => $lecture->title,
                'items' => $items,
                'subtotal' => $subtotal,
                'discount' => $discountAmount,
                'tax' => 0,
                'payment_processing_fee' => 0,
                'courier_charge' => 0,
                'total' => $paymentAmount,
                'payment_method' => 'manual',
                'payment_status' => 'completed',
                'status' => 'pending',
                'purchased_at' => now(),
                'billing_name' => $validated['billing_name'],
                'billing_phone' => $validated['billing_phone'],
                'billing_email' => $validated['billing_email'] ?? null,
                'billing_street' => $validated['billing_street'],
                'billing_division_id' => $validated['billing_division_id'],
                'billing_district_id' => $validated['billing_district_id'],
                'billing_thana_id' => $validated['billing_thana_id'],
                'billing_post' => $validated['billing_post'] ?? null,
                'additional_note' => $validated['additional_note'] ?? null,
                'has_physical_product' => false,
            ]);

            DB::commit();

            $this->sendOrderSms($purchase, $user, $tempPassword);

            return response()->json([
                'success' => true,
                'message' => 'Order created successfully!',
                'purchase_id' => $purchase->id,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Custom video lecture order creation failed: ' . $e->getMessage(), [
                'exception' => $e,
                'request' => $request->all(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create order: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Send SMS after order creation.
     */
    private function sendOrderSms(Purchase $purchase, User $user, $password): void
    {
        try {
            $phone = $user->phone;

            if (!$phone) {
                return;
            }

            $phone = preg_replace('/[^0-9+]/', '', $phone);
            if (!str_starts_with($phone, '880')) {
                $phone = ltrim($phone, '+0');
                if (!str_starts_with($phone, '880')) {
                    $phone = '880' . $phone;
                }
            }

            $smsPassword = ($password === 'use previous password') ? null : $password;

            $displayPhone = null;
            if ($smsPassword) {
                $displayPhone = preg_replace('/^88/', '', $phone);
            }

            $personName = $user->name ?? ($purchase->billing_name ?? 'N/A');

            $items = is_array($purchase->items) ? $purchase->items : [];
            $videoLink = SmsService::buildVideoLinks($items);
            SmsService::sendOrderSmsFromTemplate(
                SmsService::TEMPLATE_VIDEO,
                $phone,
                (float) $purchase->total,
                'manual',
                $displayPhone,
                $smsPassword,
                null,
                $purchase->id,
                $personName,
                [
                    'items_short' => SmsService::buildItemsShort($items),
                    'items_count' => (string) count($items),
                    'video_link' => $videoLink,
                    'drive_link' => $videoLink,
                ]
            );

            $purchase->forceFill(['sms_sent_at' => now()])->save();

            Log::info('Custom video lecture order SMS sent successfully', [
                'purchase_id' => $purchase->id,
                'phone' => $phone,
            ]);
        } catch (\Exception $e) {
            Log::error('Error sending custom video lecture order SMS: ' . $e->getMessage(), [
                'purchase_id' => $purchase->id,
                'exception' => $e,
            ]);
        }
    }

    /**
     * Prefill billing from last purchase by phone.
     */
    public function getLastPurchaseByPhone(Request $request)
    {
        $phone = $request->input('phone');

        if (!$phone) {
            return response()->json(['found' => false]);
        }

        $purchase = Purchase::where('billing_phone', $phone)
            ->orderBy('created_at', 'desc')
            ->first();

        if ($purchase) {
            return response()->json([
                'found' => true,
                'data' => [
                    'billing_name' => $purchase->billing_name,
                    'billing_email' => $purchase->billing_email,
                    'billing_street' => $purchase->billing_street,
                    'billing_division_id' => $purchase->billing_division_id,
                    'billing_district_id' => $purchase->billing_district_id,
                    'billing_thana_id' => $purchase->billing_thana_id,
                    'billing_post' => $purchase->billing_post,
                ],
            ]);
        }

        return response()->json(['found' => false]);
    }
}
