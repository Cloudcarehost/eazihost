<?php

namespace Database\Seeders;

use App\Models\EmailTemplateSharedSection;
use Illuminate\Database\Seeder;

class EmailTemplateSharedSectionSeeder extends Seeder
{
    public function run(): void
    {
        $section = EmailTemplateSharedSection::withTrashed()->firstOrNew([
            'placeholder_key' => 'contact_footer',
        ]);

        $section->fill([
            'name' => 'Contact & Support Footer',
            'description' => 'Shared contact details inserted wherever {{contact_footer}} is used. Edit this section once to update every email template.',
            'content_html' => <<<'HTML'
<hr>
<h3>📞 CONTACT &amp; SUPPORT</h3>
<p>🌐 <strong>Hosting Page:</strong><br><a href="https://www.cloudcarehost.com/">https://www.cloudcarehost.com/</a></p>
<p>📧 <strong>Support:</strong><br><a href="mailto:support@cloudcarehost.com">support@cloudcarehost.com</a></p>
<p>📧 <strong>Sales:</strong><br><a href="mailto:sales@cloudcarehost.com">sales@cloudcarehost.com</a></p>
<p>📱 <strong>Phone:</strong><br><a href="tel:+917218423375">+91 7218423375</a></p>
<p>📸 <strong>Instagram:</strong><br><a href="https://www.instagram.com/cloudcarehost?igsh=bDNxdXEzaWlrMTc1&amp;utm_source=qr">https://www.instagram.com/cloudcarehost</a></p>
<p>📘 <strong>Facebook:</strong><br><a href="https://www.facebook.com/share/1Cd8h7L9Js/">https://www.facebook.com/share/1Cd8h7L9Js/</a></p>
<p>💼 <strong>LinkedIn:</strong><br><a href="https://www.linkedin.com/company/cloud-care-host">https://www.linkedin.com/company/cloud-care-host</a></p>
<p>🎫 <strong>Support:</strong><br>For technical issues or hosting-related queries, contact our support team.<br><a href="https://www.cloudcarehost.com/contact">https://www.cloudcarehost.com/contact</a></p>
<hr>
HTML,
            'is_active' => true,
            'created_by' => $section->created_by,
            'updated_by' => null,
        ]);

        $section->deleted_at = null;
        $section->save();
    }
}
