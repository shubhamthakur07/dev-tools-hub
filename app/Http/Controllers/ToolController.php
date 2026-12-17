<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class ToolController extends Controller
{
    public function home(): InertiaResponse
    {
        return Inertia::render('Home', [
            'seo' => [
                'title' => 'DevKitHub — Free Client-Side Developer & Designer Utility Tools',
                'meta_description' => 'Fast, privacy-first, 100% client-side developer and designer tools: JSON to CSV converter, Tailwind CSS gradient generator, Cron expression generator, and SQL formatter.',
                'canonical_url' => url('/'),
            ],
        ]);
    }

    public function show(string $slug): InertiaResponse
    {
        $tools = [
            'json-to-csv' => [
                'component' => 'Tools/JsonToCsv',
                'title' => 'JSON to CSV / Excel Formatter — Free Online Converter | DevKitHub',
                'meta_description' => 'Convert JSON to CSV or Excel-ready tables, validate JSON syntax, pretty-print, and minify JSON 100% client-side in your browser.',
                'faqs' => [
                    [
                        'question' => 'Is my JSON data uploaded to a server?',
                        'answer' => 'No. All JSON parsing, validation, formatting, and CSV conversion happen 100% locally in your browser using JavaScript.',
                    ],
                    [
                        'question' => 'How are nested JSON objects handled in CSV?',
                        'answer' => 'Nested objects are automatically flattened using dot notation (for example, user.address.city) so every property becomes a clean column in Excel or Google Sheets.',
                    ],
                    [
                        'question' => 'Can I upload a .json file directly?',
                        'answer' => 'Yes, click the "Upload .json" button in the toolbar to load a local JSON file and convert or format it immediately.',
                    ],
                ],
            ],
            'tailwind-gradient-generator' => [
                'component' => 'Tools/TailwindGradientGenerator',
                'title' => 'Tailwind CSS Gradient Generator — Visual Builder | DevKitHub',
                'meta_description' => 'Visually generate Tailwind CSS gradients with direction, from/via/to color pickers, opacity controls, and one-click Tailwind & CSS code copy.',
                'faqs' => [
                    [
                        'question' => 'Do these generated classes work in Tailwind CSS v3 and v4?',
                        'answer' => 'Yes. The generator uses standard direction utilities (like bg-gradient-to-r) and arbitrary hex color values (from-[#...]) supported in both Tailwind v3 and v4.',
                    ],
                    [
                        'question' => 'Can I copy standard CSS instead of Tailwind classes?',
                        'answer' => 'Yes. Both the Tailwind utility class string and the equivalent standard CSS linear-gradient rule are displayed with one-click copy buttons.',
                    ],
                    [
                        'question' => 'How does the opacity slider work?',
                        'answer' => 'Adjusting the opacity slider appends Tailwind opacity modifiers (e.g. /80) to the color stops and converts the standard CSS output to RGBA.',
                    ],
                ],
            ],
            'cron-expression-generator' => [
                'component' => 'Tools/CronExpressionGenerator',
                'title' => 'Cron Expression Generator & Explainer | DevKitHub',
                'meta_description' => 'Create and understand cron job schedules visually with presets, 5-field dropdowns, and instant plain-English explanations.',
                'faqs' => [
                    [
                        'question' => 'What are the 5 fields in a standard cron expression?',
                        'answer' => 'From left to right, the five fields represent: Minute (0-59), Hour (0-23), Day of Month (1-31), Month (1-12), and Day of Week (0-6, where 0 is Sunday).',
                    ],
                    [
                        'question' => 'What does */5 mean in a cron schedule?',
                        'answer' => 'The */5 syntax means "every 5 units". When placed in the minute field, it runs the job every 5 minutes.',
                    ],
                    [
                        'question' => 'Can I use these expressions in Laravel Task Scheduling or Linux crontab?',
                        'answer' => 'Yes. Standard 5-field cron expressions work directly in Linux crontab, Laravel ->cron(), GitHub Actions, and most cloud schedulers.',
                    ],
                ],
            ],
            'sql-formatter' => [
                'component' => 'Tools/SqlFormatter',
                'title' => 'SQL Query Formatter & Beautifier | DevKitHub',
                'meta_description' => 'Format and beautify messy SQL queries online with 2-space or 4-space indentation and automatic keyword uppercasing.',
                'faqs' => [
                    [
                        'question' => 'Which SQL dialects are supported?',
                        'answer' => 'The formatter works with standard SQL syntax including MySQL, PostgreSQL, SQLite, SQL Server, and MariaDB.',
                    ],
                    [
                        'question' => 'Are my SQL queries stored or logged?',
                        'answer' => 'Never. All formatting runs purely in your browser, so your database schemas and queries remain completely private.',
                    ],
                    [
                        'question' => 'Can I customize indentation and keyword casing?',
                        'answer' => 'Yes. You can switch between 2-space and 4-space indentation and toggle automatic uppercasing of SQL keywords.',
                    ],
                ],
            ],
        ];

        abort_unless(isset($tools[$slug]), 404);

        $tool = $tools[$slug];

        return Inertia::render($tool['component'], [
            'seo' => [
                'title' => $tool['title'],
                'meta_description' => $tool['meta_description'],
                'canonical_url' => url("/tools/{$slug}"),
                'faqs' => $tool['faqs'],
            ],
        ]);
    }

    public function about(): InertiaResponse
    {
        return Inertia::render('About', [
            'seo' => [
                'title' => 'About DevKitHub — Privacy-First Developer & Designer Tools',
                'meta_description' => 'Learn about DevKitHub, our mission to provide fast, 100% client-side utility tools for developers and designers.',
                'canonical_url' => url('/about'),
            ],
        ]);
    }

    public function privacy(): InertiaResponse
    {
        return Inertia::render('PrivacyPolicy', [
            'seo' => [
                'title' => 'Privacy Policy | DevKitHub',
                'meta_description' => 'Read the DevKitHub privacy policy, including client-side data processing and Google AdSense cookie disclosures.',
                'canonical_url' => url('/privacy-policy'),
            ],
        ]);
    }

    public function contact(): InertiaResponse
    {
        return Inertia::render('Contact', [
            'seo' => [
                'title' => 'Contact Us | DevKitHub',
                'meta_description' => 'Get in touch with the DevKitHub team for feedback, bug reports, or tool suggestions.',
                'canonical_url' => url('/contact'),
            ],
        ]);
    }

    public function sitemap(): Response
    {
        $urls = [
            url('/'),
            url('/tools/json-to-csv'),
            url('/tools/tailwind-gradient-generator'),
            url('/tools/cron-expression-generator'),
            url('/tools/sql-formatter'),
            url('/about'),
            url('/privacy-policy'),
            url('/contact'),
        ];

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $url) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . htmlspecialchars($url, ENT_XML1, 'UTF-8') . "</loc>\n";
            $xml .= "    <changefreq>weekly</changefreq>\n";
            $xml .= "    <priority>0.8</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }
}
