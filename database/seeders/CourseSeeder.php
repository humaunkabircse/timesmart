<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Course 7 - Complete Banking Preparation Course with Subjects & Books (FIRST COURSE)
        Course::updateOrCreate(
            ['id' => 7],
            [
                'title' => 'Complete Banking Preparation Course',
                'slug' => 'complete-banking-preparation-course',
                'short_description' => 'Master all banking exam subjects with comprehensive study materials',
                'description' => 'Master all banking exam subjects with comprehensive study materials',
                'full_description' => 'This comprehensive banking preparation course covers all essential subjects required for banking exams. Choose your subjects and preferred book versions (English or Bangla) to customize your learning experience.',
                'tag' => 'Premium',
                'tag_color' => 'bg-secondary-500',
                'image' => 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?w=800',
                'price' => 0, // Will be calculated dynamically
                'original_price' => null,
                'duration' => '6 Months',
                'students_count' => 12500,
                'type' => 'with_subjects',
                'modules' => [
                    [
                        'title' => 'Introduction to Banking',
                        'description' => 'Learn the fundamentals of banking system',
                        'duration' => '2 weeks',
                        'lessons' => [
                            'Banking History',
                            'Types of Banks',
                            'Banking Regulations',
                            'Central Banking'
                        ]
                    ],
                    [
                        'title' => 'Banking Operations',
                        'description' => 'Understanding day-to-day banking operations',
                        'duration' => '3 weeks',
                        'lessons' => [
                            'Account Management',
                            'Loan Processing',
                            'Deposit Operations',
                            'Payment Systems'
                        ]
                    ]
                ],
                'learnings' => [
                    'Master all banking exam subjects',
                    'Access to comprehensive study materials',
                    'Expert guidance from experienced instructors',
                    'Practice tests and mock exams',
                    'Flexible learning schedule'
                ],
                'features' => [
                    'Lifetime access to course materials',
                    'Certificate of completion',
                    '24/7 student support',
                    'Regular updates and new content'
                ],
                'instructor' => [
                    'name' => 'Prof. Ahmed Khan',
                    'title' => 'Banking Expert',
                    'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100'
                ],
                'subjects' => [
                    [
                        'name' => 'Banking & Finance',
                        'price' => 5000,
                        'books' => [
                            [
                                'version' => 'English Version',
                                'language' => 'English',
                                'price' => 1200
                            ],
                            [
                                'version' => 'Bangla Version',
                                'language' => 'বাংলা',
                                'price' => 1000
                            ]
                        ]
                    ],
                    [
                        'name' => 'General Knowledge',
                        'price' => 4000,
                        'books' => [
                            [
                                'version' => 'English Version',
                                'language' => 'English',
                                'price' => 900
                            ],
                            [
                                'version' => 'Bangla Version',
                                'language' => 'বাংলা',
                                'price' => 800
                            ]
                        ]
                    ],
                    [
                        'name' => 'Mathematics',
                        'price' => 4500,
                        'books' => [
                            [
                                'version' => 'English Version',
                                'language' => 'English',
                                'price' => 1100
                            ],
                            [
                                'version' => 'Bangla Version',
                                'language' => 'বাংলা',
                                'price' => 950
                            ]
                        ]
                    ],
                    [
                        'name' => 'English Language',
                        'price' => 3500,
                        'books' => [
                            [
                                'version' => 'English Version',
                                'language' => 'English',
                                'price' => 850
                            ]
                        ]
                    ]
                ],
                'is_active' => true,
            ]
        );

        // Course 1 - Commercial Banking Fundamentals
        Course::updateOrCreate(
            ['id' => 1],
            [
                'title' => 'Commercial Banking Fundamentals',
                'slug' => 'commercial-banking-fundamentals',
                'short_description' => 'Master the core concepts of commercial banking including credit analysis, risk management, and customer relationship management.',
                'description' => 'This comprehensive course covers everything you need to know about commercial banking. Learn from industry experts and gain practical insights.',
                'full_description' => 'Commercial Banking Fundamentals is designed for professionals looking to build a solid foundation in banking operations. This course covers essential topics including credit analysis, risk assessment, regulatory compliance, and relationship management. Through real-world case studies and interactive exercises, you\'ll develop the skills needed to succeed in the commercial banking sector.',
                'tag' => 'Beginner',
                'tag_color' => 'bg-green-500',
                'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                'price' => 299.00,
                'original_price' => 399.00,
                'duration' => '8 Weeks',
                'students_count' => 1234,
                'type' => 'simple',
                'modules' => [
                    [
                        'title' => 'Introduction to Commercial Banking',
                        'description' => 'Understanding the banking industry and its role in the economy.',
                        'duration' => '2 hours',
                        'lessons' => [
                            'Overview of Banking Industry',
                            'Types of Banks and Their Functions',
                            'Regulatory Framework',
                            'Banking Products and Services'
                        ]
                    ],
                    [
                        'title' => 'Credit Analysis and Risk Management',
                        'description' => 'Learn how to assess creditworthiness and manage banking risks.',
                        'duration' => '4 hours',
                        'lessons' => [
                            'Financial Statement Analysis',
                            'Credit Scoring Models',
                            'Risk Assessment Techniques',
                            'Collateral Management'
                        ]
                    ]
                ],
                'learnings' => [
                    'Understand commercial banking operations',
                    'Analyze credit risks effectively',
                    'Manage customer relationships',
                    'Navigate regulatory requirements',
                    'Develop financial analysis skills'
                ],
                'features' => [
                    'Certificate of Completion',
                    'Lifetime Access',
                    '24/7 Support',
                    'Interactive Quizzes',
                    'Real-world Case Studies',
                    'Expert Instructors'
                ],
                'instructor' => [
                    'name' => 'John Smith',
                    'title' => 'Senior Banking Executive',
                    'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80'
                ],
                'subjects' => null,
                'is_active' => true,
            ]
        );

        // Course 2 - Advanced Financial Analysis
        Course::updateOrCreate(
            ['id' => 2],
            [
                'title' => 'Advanced Financial Analysis',
                'slug' => 'advanced-financial-analysis',
                'short_description' => 'Deep dive into advanced financial modeling, valuation techniques, and strategic financial decision-making.',
                'description' => 'Take your financial analysis skills to the next level with advanced techniques and methodologies.',
                'full_description' => 'Advanced Financial Analysis is designed for finance professionals who want to master complex financial modeling and valuation techniques. This course covers advanced Excel modeling, DCF valuation, LBO modeling, and strategic financial analysis. You\'ll work through real-world case studies and build sophisticated financial models.',
                'tag' => 'Advanced',
                'tag_color' => 'bg-blue-500',
                'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                'price' => 499.00,
                'original_price' => 699.00,
                'duration' => '12 Weeks',
                'students_count' => 856,
                'type' => 'simple',
                'modules' => [
                    [
                        'title' => 'Advanced Excel Modeling',
                        'description' => 'Master complex Excel functions and financial modeling techniques.',
                        'duration' => '5 hours',
                        'lessons' => [
                            'Advanced Excel Functions',
                            'Financial Modeling Best Practices',
                            'Scenario Analysis',
                            'Sensitivity Analysis'
                        ]
                    ],
                    [
                        'title' => 'DCF Valuation',
                        'description' => 'Learn Discounted Cash Flow valuation methodologies.',
                        'duration' => '6 hours',
                        'lessons' => [
                            'Free Cash Flow Calculation',
                            'WACC Estimation',
                            'Terminal Value Methods',
                            'Valuation Modeling'
                        ]
                    ]
                ],
                'learnings' => [
                    'Build advanced financial models',
                    'Perform DCF valuations',
                    'Analyze complex financial statements',
                    'Make strategic financial decisions',
                    'Present financial analysis effectively'
                ],
                'features' => [
                    'Advanced Certification',
                    'Practical Projects',
                    'Mentor Support',
                    'Industry Templates',
                    'Peer Network Access',
                    'Career Guidance'
                ],
                'instructor' => [
                    'name' => 'Sarah Johnson',
                    'title' => 'CFO & Financial Strategist',
                    'avatar' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80'
                ],
                'subjects' => null,
                'is_active' => true,
            ]
        );

        // Course 3 - Risk Management & Compliance
        Course::updateOrCreate(
            ['id' => 3],
            [
                'title' => 'Risk Management & Compliance',
                'slug' => 'risk-management-compliance',
                'short_description' => 'Comprehensive guide to banking risk management, regulatory compliance, and internal controls.',
                'description' => 'Master risk management frameworks and ensure regulatory compliance in banking operations.',
                'full_description' => 'Risk Management & Compliance is essential for banking professionals who need to understand and implement robust risk management frameworks. This course covers credit risk, operational risk, market risk, and regulatory compliance requirements. Learn from compliance experts and risk management professionals.',
                'tag' => 'Professional',
                'tag_color' => 'bg-purple-500',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                'price' => 399.00,
                'original_price' => 549.00,
                'duration' => '10 Weeks',
                'students_count' => 1567,
                'type' => 'simple',
                'modules' => [
                    [
                        'title' => 'Risk Management Framework',
                        'description' => 'Understanding risk management principles and frameworks.',
                        'duration' => '4 hours',
                        'lessons' => [
                            'Types of Banking Risks',
                            'Risk Assessment Methods',
                            'Risk Mitigation Strategies',
                            'Risk Monitoring'
                        ]
                    ],
                    [
                        'title' => 'Regulatory Compliance',
                        'description' => 'Navigate banking regulations and compliance requirements.',
                        'duration' => '5 hours',
                        'lessons' => [
                            'Basel III Requirements',
                            'AML/KYC Compliance',
                            'Reporting Requirements',
                            'Audit and Inspection'
                        ]
                    ]
                ],
                'learnings' => [
                    'Identify and assess banking risks',
                    'Implement risk management frameworks',
                    'Ensure regulatory compliance',
                    'Develop internal controls',
                    'Manage risk reporting'
                ],
                'features' => [
                    'Compliance Certification',
                    'Regulatory Updates',
                    'Industry Expert Access',
                    'Compliance Templates',
                    'Case Study Library',
                    'Professional Network'
                ],
                'instructor' => [
                    'name' => 'Michael Chen',
                    'title' => 'Risk Management Director',
                    'avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80'
                ],
                'subjects' => null,
                'is_active' => true,
            ]
        );

        // Course 4 - Investment Banking Essentials
        Course::updateOrCreate(
            ['id' => 4],
            [
                'title' => 'Investment Banking Essentials',
                'slug' => 'investment-banking-essentials',
                'short_description' => 'Learn the fundamentals of investment banking including M&A, IPOs, and capital markets.',
                'description' => 'Get comprehensive training in investment banking operations and transactions.',
                'full_description' => 'Investment Banking Essentials provides a complete overview of investment banking operations. Learn about mergers and acquisitions, initial public offerings, debt and equity capital markets, and corporate finance advisory. This course is perfect for finance professionals entering investment banking.',
                'tag' => 'Premium',
                'tag_color' => 'bg-yellow-500',
                'image' => 'https://images.unsplash.com/photo-1579621970563-ebec7560ff3e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                'price' => 599.00,
                'original_price' => 899.00,
                'duration' => '14 Weeks',
                'students_count' => 642,
                'type' => 'simple',
                'modules' => [
                    [
                        'title' => 'Introduction to Investment Banking',
                        'description' => 'Understanding investment banking structure and services.',
                        'duration' => '3 hours',
                        'lessons' => [
                            'Investment Banking Overview',
                            'Banking Divisions',
                            'Client Types',
                            'Industry Structure'
                        ]
                    ],
                    [
                        'title' => 'M&A Transactions',
                        'description' => 'Master mergers and acquisitions processes.',
                        'duration' => '6 hours',
                        'lessons' => [
                            'M&A Process Overview',
                            'Valuation in M&A',
                            'Deal Structuring',
                            'Due Diligence'
                        ]
                    ]
                ],
                'learnings' => [
                    'Understand investment banking operations',
                    'Structure M&A transactions',
                    'Execute IPOs and capital raises',
                    'Build financial models',
                    'Prepare pitch books'
                ],
                'features' => [
                    'Investment Banking Certification',
                    'Deal Simulation Exercises',
                    'Industry Networking',
                    'Career Placement Support',
                    'Exclusive Content',
                    'VIP Access'
                ],
                'instructor' => [
                    'name' => 'David Williams',
                    'title' => 'Managing Director, Investment Banking',
                    'avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80'
                ],
                'subjects' => null,
                'is_active' => true,
            ]
        );

        // Course 5 - Digital Banking Transformation
        Course::updateOrCreate(
            ['id' => 5],
            [
                'title' => 'Digital Banking Transformation',
                'slug' => 'digital-banking-transformation',
                'short_description' => 'Explore the future of banking with digital transformation strategies, fintech innovations, and technology integration.',
                'description' => 'Stay ahead of the curve with digital banking transformation strategies.',
                'full_description' => 'Digital Banking Transformation covers the latest trends and technologies reshaping the banking industry. Learn about fintech innovations, digital payment systems, blockchain in banking, AI and machine learning applications, and customer experience transformation.',
                'tag' => 'Trending',
                'tag_color' => 'bg-pink-500',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                'price' => 449.00,
                'original_price' => 649.00,
                'duration' => '9 Weeks',
                'students_count' => 923,
                'type' => 'simple',
                'modules' => [
                    [
                        'title' => 'Fintech Landscape',
                        'description' => 'Understanding the fintech ecosystem and its impact.',
                        'duration' => '4 hours',
                        'lessons' => [
                            'Fintech Overview',
                            'Key Players and Startups',
                            'Technology Trends',
                            'Market Disruption'
                        ]
                    ],
                    [
                        'title' => 'Digital Banking Platforms',
                        'description' => 'Building and managing digital banking platforms.',
                        'duration' => '5 hours',
                        'lessons' => [
                            'Platform Architecture',
                            'API Integration',
                            'Security and Compliance',
                            'User Experience Design'
                        ]
                    ]
                ],
                'learnings' => [
                    'Understand fintech ecosystem',
                    'Implement digital banking solutions',
                    'Leverage emerging technologies',
                    'Transform customer experience',
                    'Navigate regulatory challenges'
                ],
                'features' => [
                    'Digital Innovation Certificate',
                    'Technology Access',
                    'Startup Connections',
                    'Innovation Labs',
                    'Tech Toolkits',
                    'Future Trends Updates'
                ],
                'instructor' => [
                    'name' => 'Emily Rodriguez',
                    'title' => 'Chief Digital Officer',
                    'avatar' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80'
                ],
                'subjects' => null,
                'is_active' => true,
            ]
        );

        // Course 6 - Personal Banking & Wealth Management
        Course::updateOrCreate(
            ['id' => 6],
            [
                'title' => 'Personal Banking & Wealth Management',
                'slug' => 'personal-banking-wealth-management',
                'short_description' => 'Master personal banking services, wealth management strategies, and client advisory skills.',
                'description' => 'Excel in personal banking and wealth management advisory roles.',
                'full_description' => 'Personal Banking & Wealth Management teaches you how to provide exceptional service to personal banking clients and manage wealth portfolios. Learn about investment products, retirement planning, estate planning, and relationship management.',
                'tag' => 'Specialized',
                'tag_color' => 'bg-indigo-500',
                'image' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                'price' => 349.00,
                'original_price' => 499.00,
                'duration' => '10 Weeks',
                'students_count' => 1089,
                'type' => 'simple',
                'modules' => [
                    [
                        'title' => 'Personal Banking Products',
                        'description' => 'Understanding personal banking products and services.',
                        'duration' => '3 hours',
                        'lessons' => [
                            'Deposit Products',
                            'Lending Products',
                            'Payment Solutions',
                            'Product Recommendations'
                        ]
                    ],
                    [
                        'title' => 'Wealth Management',
                        'description' => 'Portfolio management and investment advisory.',
                        'duration' => '6 hours',
                        'lessons' => [
                            'Investment Strategies',
                            'Risk Profiling',
                            'Portfolio Construction',
                            'Performance Monitoring'
                        ]
                    ]
                ],
                'learnings' => [
                    'Understand personal banking products',
                    'Provide investment advice',
                    'Build client relationships',
                    'Create financial plans',
                    'Manage wealth portfolios'
                ],
                'features' => [
                    'Wealth Management Certificate',
                    'Client Simulation Exercises',
                    'Investment Tools Access',
                    'Professional Network',
                    'Industry Best Practices',
                    'Continuing Education'
                ],
                'instructor' => [
                    'name' => 'Robert Taylor',
                    'title' => 'Senior Wealth Advisor',
                    'avatar' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80'
                ],
                'subjects' => null,
                'is_active' => true,
            ]
        );
    }
}

