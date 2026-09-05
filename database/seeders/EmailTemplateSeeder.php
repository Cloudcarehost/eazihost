<?php

namespace Database\Seeders;

use App\Models\EmailTemplate;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use RuntimeException;

class EmailTemplateSeeder extends Seeder
{
    /** @var array<string, string> */
    private const PLACEHOLDERS = [
        '[#TICKET]' => '{{ticket_number}}',
        '[AMOUNT]' => '{{amount}}',
        '[Bandwidth]' => '{{bandwidth}}',
        '[CLIENT AREA LINK]' => '{{client_area_link}}',
        '[Client Name]' => '{{client_name}}',
        '[Control Panel]' => '{{control_panel}}',
        '[CPANEL/PANEL]' => '{{cpanel_panel}}',
        '[CPU]' => '{{cpu}}',
        '[CURRENT PLAN]' => '{{current_plan}}',
        '[DATE]' => '{{date}}',
        '[DESCRIPTION]' => '{{description}}',
        '[DOMAIN]' => '{{domain}}',
        '[INVESTIGATING / IN PROGRESS / MONITORING]' => '{{status}}',
        '[INVOICE NUMBER]' => '{{invoice_number}}',
        '[IP]' => '{{ip}}',
        '[ISSUE]' => '{{issue}}',
        '[Location]' => '{{location}}',
        '[NEW PLAN]' => '{{new_plan}}',
        '[OS]' => '{{os}}',
        '[PERIOD]' => '{{period}}',
        '[PLAN NAME]' => '{{selected_plan_name}}',
        '[PLAN]' => '{{selected_plan_name}}',
        '[Port Speed]' => '{{port_speed}}',
        '[PRICE]' => '{{selected_plan_pricing}}',
        '[RAM]' => '{{ram}}',
        '[REASON]' => '{{reason}}',
        '[SERVER]' => '{{server}}',
        '[SERVICE]' => '{{service}}',
        '[Storage]' => '{{storage}}',
        '[WHAT WAS DONE]' => '{{what_was_done}}',
    ];

    /** @var array<int, string> */
    private const CATEGORIES = [
        1 => 'General Sales', 2 => 'General Sales', 3 => 'Hosting Sales',
        4 => 'Hosting Sales', 5 => 'Hosting Sales', 6 => 'Hosting Sales',
        7 => 'Custom Quotes', 8 => 'Hosting Sales', 9 => 'Hosting Sales',
        10 => 'Migration', 11 => 'Account & Billing', 12 => 'Account & Billing',
        13 => 'Account & Billing', 14 => 'Onboarding', 15 => 'General Sales',
        16 => 'Technical Support', 17 => 'General Sales', 18 => 'General Sales',
        19 => 'Sales Follow-up', 20 => 'Sales Follow-up', 21 => 'Custom Quotes',
        22 => 'Technical Support', 23 => 'Technical Support', 24 => 'General Sales',
        25 => 'General Sales',
    ];

    public function run(): void
    {
        $this->call(EmailTemplateSharedSectionSeeder::class);

        $sourcePath = database_path('seeders/data/email-templates-source.txt');
        $source = file_get_contents($sourcePath);

        if ($source === false) {
            throw new RuntimeException("Unable to read email template source: {$sourcePath}");
        }

        $source = str_replace(["\r\n", "\r"], "\n", $source);
        preg_match_all(
            '/^TEMPLATE\s+(\d+)\s+—\s+(.+?)\s*\n+(.*?)(?=^TEMPLATE\s+\d+\s+—|\z)/msu',
            $source,
            $matches,
            PREG_SET_ORDER
        );

        if (count($matches) !== 25) {
            throw new RuntimeException('Expected 25 approved email templates, found '.count($matches).'.');
        }

        foreach ($matches as $match) {
            $number = (int) $match[1];
            $name = trim($match[2], " \t\n\r\0\x0B\"");
            $templateText = trim($match[3]);

            if (! preg_match('/^Subject:-\s*(.+?)\s*\n+(.*)$/su', $templateText, $parts)) {
                throw new RuntimeException("Template {$number} does not contain a valid subject line.");
            }

            $code = sprintf('template-%02d-%s', $number, Str::slug($name));

            // Seed only missing records so later admin edits are never overwritten.
            if (EmailTemplate::withTrashed()->where('code', $code)->exists()) {
                continue;
            }

            $subject = $this->replaceVariables(trim($parts[1]));
            $body = $this->prepareBody(trim($parts[2]));

            EmailTemplate::create([
                'name' => sprintf('Template %02d — %s', $number, $name),
                'code' => $code,
                'category' => self::CATEGORIES[$number] ?? 'General',
                'description' => "Approved CloudCareHost email template {$number}.",
                'subject' => $subject,
                'body_html' => $this->toHtml($body),
                'is_active' => true,
                'sort_order' => $number,
            ]);
        }
    }

    private function prepareBody(string $body): string
    {
        // Template 07's old custom quote price example was explicitly retired.
        $body = preg_replace(
            '/^Estimated Price\s*\nMonthly:\s*\[PRICE\]\s*\nQuarterly:\s*\[PRICE\]\s*\nAnnually:\s*\[PRICE\]\s*$/miu',
            '',
            $body
        ) ?? $body;

        // Replace each repeated contact block with one centrally editable section.
        $body = preg_replace(
            '/^📞\s*CONTACT\s*&\s*SUPPORT\s*$.*?^━+\s*$/msu',
            '{{contact_footer}}',
            $body
        ) ?? $body;

        // Use canonical public URLs while preserving all other approved wording.
        $body = str_replace([
            'https://www.cloudcarehost.com/hosting/shared',
            'https://www.cloudcarehost.com/hosting/wordpress',
            'https://www.cloudcarehost.com/hosting/woo-commerce',
            'https://www.cloudcarehost.com/hosting/vps',
            'https://www.cloudcarehost.com/hosting/dedicated',
            'https://www.cloudcarehost.com/hosting/reseller',
        ], [
            'https://www.cloudcarehost.com/shared-hosting',
            'https://www.cloudcarehost.com/managed-wordpress-hosting',
            'https://www.cloudcarehost.com/woocommerce-hosting',
            'https://www.cloudcarehost.com/vps-hosting',
            'https://www.cloudcarehost.com/dedicated-server',
            'https://www.cloudcarehost.com/reseller-hosting',
        ], $body);

        // Catalogue prices always come from plan_prices for the chosen currency/cycle.
        $body = preg_replace_callback(
            '/^(.+?)\s+—\s+\$[0-9,.]+\/month\s*$/mu',
            fn (array $match) => trim($match[1]).' — {{plan_price:'.Str::slug(trim($match[1])).'}}',
            $body
        ) ?? $body;

        return $this->replaceVariables($body);
    }

    private function replaceVariables(string $content): string
    {
        return str_ireplace(array_keys(self::PLACEHOLDERS), array_values(self::PLACEHOLDERS), $content);
    }

    private function toHtml(string $body): string
    {
        $lines = preg_split('/\n/u', $body) ?: [];
        $html = [];
        $listItems = [];

        $flushList = function () use (&$html, &$listItems): void {
            if ($listItems === []) {
                return;
            }

            $html[] = '<ul>'.implode('', array_map(fn (string $item) => '<li>'.$item.'</li>', $listItems)).'</ul>';
            $listItems = [];
        };

        foreach ($lines as $line) {
            $line = trim($line);

            if ($line === '') {
                $flushList();
                continue;
            }

            if ($line === '{{contact_footer}}') {
                $flushList();
                $html[] = $line;
                continue;
            }

            if (preg_match('/^[•✓]\s*(.+)$/u', $line, $item)) {
                $listItems[] = $this->inlineHtml($item[1]);
                continue;
            }

            $flushList();
            $html[] = '<p>'.$this->inlineHtml($line).'</p>';
        }

        $flushList();

        return implode("\n", $html);
    }

    private function inlineHtml(string $line): string
    {
        $escaped = e($line);

        return preg_replace_callback(
            '~https?://[^\s<]+~u',
            fn (array $match) => '<a href="'.$match[0].'">'.$match[0].'</a>',
            $escaped
        ) ?? $escaped;
    }
}
