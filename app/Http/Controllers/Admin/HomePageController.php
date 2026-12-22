<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class HomePageController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view home page', only: ['index']),
            new Middleware('permission:edit home page', only: ['update', 'updateOrder', 'uploadAtGlanceImage']),
        ];
    }
    /**
     * Display the homepage settings form
     */
    public function index()
    {
        $settings = SiteSetting::getAll();

        // Parse JSON fields if they exist
        $features = [];
        $shortFeatures = [];
        $atGlanceItems = [];
        $sideButtons = [];

        if (isset($settings['home_why_choose_features']) && !empty($settings['home_why_choose_features'])) {
            $features = json_decode($settings['home_why_choose_features'], true) ?? [];
        }

        if (old('home_short_features_json')) {
            $decoded = json_decode(old('home_short_features_json'), true);
            if (is_array($decoded)) {
                $shortFeatures = $decoded;
            }
        } elseif (isset($settings['home_short_features']) && !empty($settings['home_short_features'])) {
            $shortFeatures = json_decode($settings['home_short_features'], true) ?? [];
        }

        if (old('home_hero_side_buttons')) {
            $sideButtons = old('home_hero_side_buttons');
        } elseif (isset($settings['home_hero_side_buttons']) && !empty($settings['home_hero_side_buttons'])) {
            $sideButtons = json_decode($settings['home_hero_side_buttons'], true) ?? [];
        }

        if (old('home_at_glance_items_json')) {
            $decoded = json_decode(old('home_at_glance_items_json'), true);
            if (is_array($decoded)) {
                $atGlanceItems = $decoded;
            }
        } elseif (isset($settings['home_at_glance_items']) && !empty($settings['home_at_glance_items'])) {
            $atGlanceItems = json_decode($settings['home_at_glance_items'], true) ?? [];
        }

        return view('admin.home-pages.index', compact('settings', 'features', 'shortFeatures', 'atGlanceItems', 'sideButtons'));
    }

    /**
     * Update homepage settings
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            // Hero Slider Section
            'home_hero_slider_enabled' => 'nullable|boolean',
            'home_hero_slider_speed' => 'nullable|numeric|min:2|max:30',
            'home_hero_side_buttons' => 'nullable|array|max:6',
            'home_hero_side_buttons.*.text' => 'required|string|max:100',
            'home_hero_side_buttons.*.link' => 'nullable|string|max:255',
            'home_hero_side_buttons.*.bg_color' => 'nullable|string|max:7',
            'home_hero_side_buttons.*.text_color' => 'nullable|string|max:7',
            'home_hero_side_buttons.*.children' => 'nullable|array',
            'home_hero_side_buttons.*.children.*.text' => 'required|string|max:100',
            'home_hero_side_buttons.*.children.*.link' => 'required|string|max:255',

            // Courses Section
            'home_courses_enabled' => 'nullable|boolean',
            'home_courses_title' => 'nullable|string|max:255',
            'home_courses_description' => 'nullable|string|max:500',

            // Free Resources Section
            'home_free_resources_enabled' => 'nullable|boolean',
            'home_free_resources_title' => 'nullable|string|max:255',
            'home_free_resources_description' => 'nullable|string|max:500',

            // Handnote Section
            'home_handnote_enabled' => 'nullable|boolean',
            'home_handnote_title' => 'nullable|string|max:255',
            'home_handnote_description' => 'nullable|string|max:500',
            'home_video_lectures_enabled' => 'nullable|boolean',
            'home_video_lectures_title' => 'nullable|string|max:255',
            'home_video_lectures_description' => 'nullable|string|max:500',

            // Services Section
            'home_services_enabled' => 'nullable|boolean',
            'home_services_title' => 'nullable|string|max:255',
            'home_services_description' => 'nullable|string|max:500',

            // Resource Persons Section
            'home_resource_persons_enabled' => 'nullable|boolean',
            'home_resource_persons_title' => 'nullable|string|max:255',
            'home_resource_persons_description' => 'nullable|string|max:500',

            // Question Bank Section
            'home_question_bank_enabled' => 'nullable|boolean',
            'home_question_bank_title' => 'nullable|string|max:255',
            'home_question_bank_description' => 'nullable|string|max:500',

            // Why Choose Us Section
            'home_why_choose_title' => 'nullable|string|max:255',
            'home_why_choose_description' => 'nullable|string|max:500',
            'home_why_choose_enabled' => 'nullable|boolean',
            'home_why_choose_features' => 'nullable|array',
            'home_why_choose_features.*.title' => 'nullable|string|max:255',
            'home_why_choose_features.*.description' => 'nullable|string|max:500',
            'home_why_choose_features.*.icon' => 'nullable|string|max:100',
            'home_why_choose_cta_enabled' => 'nullable|boolean',
            'home_why_choose_cta_title' => 'nullable|string|max:255',
            'home_why_choose_cta_description' => 'nullable|string|max:500',
            'home_why_choose_cta_button_text' => 'nullable|string|max:100',
            'home_why_choose_cta_button_link' => 'nullable|string|max:255',
            'home_why_choose_cta_button2_text' => 'nullable|string|max:100',
            'home_why_choose_cta_button2_link' => 'nullable|string|max:255',

            // Short Features Section
            'home_short_features_enabled' => 'nullable|boolean',
            'home_short_features' => 'nullable|array|max:6',
            'home_short_features.*.title' => 'nullable|string|max:255',
            'home_short_features.*.description' => 'nullable|string|max:500',
            'home_short_features.*.icon' => 'nullable|string|max:100',
            'home_short_features.*.link' => 'nullable|string|max:255',
            'home_short_features.*.background_color' => 'nullable|string|max:7',
            'home_short_features.*.text_color' => 'nullable|string|max:7',
            'home_short_features_json' => 'nullable|string',

            // Timesmart at a Glance Section
            'home_at_glance_enabled' => 'nullable|boolean',
            'home_at_glance_title' => 'nullable|string|max:255',
            'home_at_glance_subheading' => 'nullable|string|max:500',
            'home_at_glance_items' => 'nullable|array',
            'home_at_glance_items.*.heading' => 'nullable|string|max:255',
            'home_at_glance_items.*.description' => 'nullable|string|max:500',
            'home_at_glance_items.*.link' => 'nullable|string|max:255',
            'home_at_glance_items.*.order' => 'nullable|integer|min:0',
            'home_at_glance_items.*.existing_image' => 'nullable|string|max:500',
            'home_at_glance_items.*.remove_image' => 'nullable|boolean',
            'home_at_glance_delete_images' => 'nullable|array',
            'home_at_glance_delete_images.*' => 'nullable|string|max:500',
            'home_at_glance_items_json' => 'nullable|string',
        ]);

        $atGlanceItems = $this->processAtGlanceItems($request);
        SiteSetting::setValue('home_at_glance_items', json_encode($atGlanceItems));
        unset($validated['home_at_glance_items']);

        $sideButtons = $this->processHeroSideButtons($request->input('home_hero_side_buttons', []));
        SiteSetting::setValue('home_hero_side_buttons', json_encode($sideButtons));
        unset($validated['home_hero_side_buttons']);

        $shortFeatures = $this->processShortFeatures($request);
        SiteSetting::setValue('home_short_features', json_encode($shortFeatures));
        unset($validated['home_short_features'], $validated['home_short_features_json']);

        foreach ($validated as $key => $value) {
            if ($key === 'home_why_choose_features') {
                // Store as JSON
                SiteSetting::setValue($key, json_encode(array_values($value ?? [])));
            } elseif (str_ends_with($key, '_enabled')) {
                // Store boolean values as '1' or '0'
                SiteSetting::setValue($key, $request->has($key) && $request->input($key) == '1' ? '1' : '0');
            } else {
                SiteSetting::setValue($key, $value);
            }
        }

        return redirect()->route('admin.home-pages.index')->with('success', 'Homepage settings updated successfully');
    }

    /**
     * Update homepage section order
     */
    public function updateOrder(Request $request)
    {
        $validated = $request->validate([
            'sections' => 'required|array',
            'sections.*' => 'required|string|in:heroSlider,shortFeatures,courses,videoLectures,freeResources,handnote,services,resourcePersons,questionBank,atGlance,whyChooseUs',
        ]);

        // Store the order as JSON
        SiteSetting::setValue('homepage_section_order', json_encode($validated['sections']));

        return response()->json([
            'success' => true,
            'message' => 'Section order updated successfully'
        ]);
    }

    /**
     * Upload a cropped at-a-glance card image.
     */
    public function uploadAtGlanceImage(Request $request)
    {
        $request->validate([
            'cropped_image' => 'required|image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);

        try {
            $directory = 'homepage-at-glance';
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
            }

            $file = $request->file('cropped_image');
            $extension = $file->getClientOriginalExtension() ?: 'jpg';
            $filename = 'at_glance_' . time() . '_' . uniqid() . '.' . $extension;
            $path = $file->storeAs($directory, $filename, 'public');

            return response()->json([
                'success' => true,
                'path' => $path,
                'url' => Storage::url($path),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error uploading image: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Normalize short feature data from admin form.
     */
    private function processShortFeatures(Request $request): array
    {
        $rawFeatures = [];

        $json = $request->input('home_short_features_json');
        if (is_string($json) && $json !== '') {
            $decoded = json_decode($json, true);
            if (is_array($decoded)) {
                $rawFeatures = $decoded;
            }
        }

        if (empty($rawFeatures)) {
            $fallback = $request->input('home_short_features', []);
            $rawFeatures = is_array($fallback) ? $fallback : [];
        }

        if (!is_array($rawFeatures)) {
            return [];
        }

        $features = [];

        foreach (array_slice(array_values($rawFeatures), 0, 6) as $feature) {
            if (!is_array($feature)) {
                continue;
            }

            $title = trim($feature['title'] ?? '');
            $description = trim($feature['description'] ?? '');
            $icon = trim($feature['icon'] ?? '');
            $link = trim($feature['link'] ?? '');
            $backgroundColor = $this->normalizeHexColor($feature['background_color'] ?? '', '#f8f9fa');
            $textColor = $this->normalizeHexColor($feature['text_color'] ?? '', '#111827');

            if ($title === '' && $description === '' && $icon === '' && $link === '') {
                continue;
            }

            $features[] = [
                'title' => $title,
                'description' => $description,
                'icon' => $icon !== '' ? $icon : 'ri-file-list-line',
                'link' => $link,
                'background_color' => $backgroundColor,
                'text_color' => $textColor,
            ];
        }

        return $features;
    }

    /**
     * Normalize a hex color value or return the default.
     */
    private function normalizeHexColor(?string $color, string $default): string
    {
        $color = trim($color ?? '');

        if ($color === '') {
            return $default;
        }

        if (!preg_match('/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/', $color)) {
            return $default;
        }

        return $color;
    }

    /**
     * Normalize hero side button data from admin form.
     */
    private function processHeroSideButtons(mixed $rawButtons): array
    {
        if (!is_array($rawButtons)) {
            return [];
        }

        $buttons = [];

        foreach (array_slice(array_values($rawButtons), 0, 6) as $button) {
            if (!is_array($button)) {
                continue;
            }

            $text = trim($button['text'] ?? '');
            if ($text === '') {
                continue;
            }

            $children = [];
            foreach ($button['children'] ?? [] as $child) {
                if (!is_array($child)) {
                    continue;
                }

                $childText = trim($child['text'] ?? '');
                $childLink = trim($child['link'] ?? '');

                if ($childText === '' || $childLink === '') {
                    continue;
                }

                $children[] = [
                    'text' => $childText,
                    'link' => $childLink,
                ];
            }

            $buttons[] = [
                'text' => $text,
                'link' => trim($button['link'] ?? ''),
                'bg_color' => $this->normalizeHexColor($button['bg_color'] ?? '', '#1ab69d'),
                'text_color' => $this->normalizeHexColor($button['text_color'] ?? '', '#FFFFFF'),
                'children' => $children,
            ];
        }

        return $buttons;
    }

    /**
     * Process at-a-glance items and clean up unused images.
     */
    private function processAtGlanceItems(Request $request): array
    {
        $existingSetting = SiteSetting::getValue('home_at_glance_items');
        $existingItems = !empty($existingSetting) ? json_decode($existingSetting, true) ?? [] : [];
        $oldImages = collect($existingItems)->pluck('image')->filter()->unique()->values()->all();

        $rawItems = $this->getAtGlanceItemsFromRequest($request);
        $explicitDeletes = collect($request->input('home_at_glance_delete_images', []))
            ->filter()
            ->map(fn ($path) => $this->normalizeAtGlanceImagePath($path))
            ->filter()
            ->unique()
            ->values()
            ->all();

        $items = [];
        $keptImages = [];

        foreach ($rawItems as $item) {
            if (!is_array($item)) {
                continue;
            }

            $heading = trim($item['heading'] ?? '');
            $description = trim($item['description'] ?? '');
            $link = trim($item['link'] ?? '');
            $order = (int) ($item['order'] ?? 0);

            $removeImage = filter_var($item['remove_image'] ?? false, FILTER_VALIDATE_BOOLEAN);
            $existingImage = $this->normalizeAtGlanceImagePath($item['existing_image'] ?? null);
            $imagePath = null;

            if ($removeImage) {
                if ($this->isValidAtGlanceImagePath($existingImage)) {
                    $explicitDeletes[] = $existingImage;
                }
            } elseif ($this->isValidAtGlanceImagePath($existingImage)) {
                $imagePath = $existingImage;
                $keptImages[] = $imagePath;
            }

            if ($heading === '' && $description === '' && $link === '' && empty($imagePath)) {
                continue;
            }

            $items[] = [
                'heading' => $heading,
                'description' => $description,
                'link' => $link,
                'order' => $order,
                'image' => $imagePath,
            ];
        }

        usort($items, fn ($a, $b) => ($a['order'] ?? 0) <=> ($b['order'] ?? 0));

        $keptImages = array_values(array_unique($keptImages));
        $explicitDeletes = array_values(array_unique($explicitDeletes));

        foreach ($explicitDeletes as $path) {
            if (!in_array($path, $keptImages, true)) {
                $this->deleteAtGlanceImage($path);
            }
        }

        foreach ($oldImages as $oldImage) {
            if (!in_array($oldImage, $keptImages, true)) {
                $this->deleteAtGlanceImage($oldImage);
            }
        }

        $this->purgeOrphanAtGlanceImages($keptImages);

        return $items;
    }

    /**
     * Read submitted at-a-glance cards from POST array or JSON fallback.
     */
    private function getAtGlanceItemsFromRequest(Request $request): array
    {
        $rawItems = $request->input('home_at_glance_items', []);

        if (!is_array($rawItems) || empty($rawItems)) {
            $json = $request->input('home_at_glance_items_json');
            if (is_string($json) && $json !== '') {
                $decoded = json_decode($json, true);
                if (is_array($decoded)) {
                    $rawItems = $decoded;
                }
            }
        }

        if (!is_array($rawItems)) {
            return [];
        }

        return array_values($rawItems);
    }

    private function normalizeAtGlanceImagePath(?string $path): ?string
    {
        if (!is_string($path) || trim($path) === '') {
            return null;
        }

        $path = str_replace('\\', '/', trim($path));

        if (str_contains($path, '/storage/')) {
            $path = preg_replace('#^.*?/storage/#', '', $path) ?? $path;
        }

        if (str_starts_with($path, 'storage/')) {
            $path = substr($path, 8);
        }

        return $path;
    }

    private function isValidAtGlanceImagePath(?string $path): bool
    {
        $path = $this->normalizeAtGlanceImagePath($path);

        return is_string($path)
            && $path !== ''
            && str_starts_with($path, 'homepage-at-glance/');
    }

    private function deleteAtGlanceImage(?string $path): void
    {
        if (!$this->isValidAtGlanceImagePath($path)) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * Remove any files in homepage-at-glance not referenced by saved cards.
     */
    private function purgeOrphanAtGlanceImages(array $keptImages): void
    {
        $directory = 'homepage-at-glance';

        if (!Storage::disk('public')->exists($directory)) {
            return;
        }

        foreach (Storage::disk('public')->files($directory) as $file) {
            if (!in_array($file, $keptImages, true)) {
                Storage::disk('public')->delete($file);
            }
        }
    }
}



