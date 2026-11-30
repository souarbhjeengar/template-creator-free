<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class LegalTemplate extends Model
{
    protected $fillable = [
        'name',
        'code',
        'subject',
        'body',
        'header_image_path',
        'footer_type',
        'footer_text',
        'footer_image_path',
        'signature_image_path',
        'is_active',
        'is_hindi',
    ];

    protected $appends = [
        'header_image_url',
        'footer_image_url',
        'signature_image_url',
        'display_name',
        'display_subject',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_hindi' => 'boolean',
    ];

    protected $attributes = [
        'is_active' => true,
        'is_hindi' => false,
    ];

    public function getHeaderImageUrlAttribute(): ?string
    {
        return $this->header_image_path ? \Illuminate\Support\Facades\Storage::disk('public')->url($this->header_image_path) : null;
    }

    public function getFooterImageUrlAttribute(): ?string
    {
        return $this->footer_image_path ? \Illuminate\Support\Facades\Storage::disk('public')->url($this->footer_image_path) : null;
    }

    public function getSignatureImageUrlAttribute(): ?string
    {
        return $this->signature_image_path ? \Illuminate\Support\Facades\Storage::disk('public')->url($this->signature_image_path) : null;
    }

    public function getDisplayNameAttribute(): string
    {
        $name = (string) $this->name;
        if (self::isKrutiDevContent($name)) {
            $uni = \App\Services\KrutiDevConverterService::krutiToUnicode($name);
            return $uni !== '' ? $uni : $name;
        }
        return $name;
    }

    public function getDisplaySubjectAttribute(): string
    {
        $subj = (string) ($this->subject ?? '');
        if ($subj !== '' && self::isKrutiDevContent($subj)) {
            $uni = \App\Services\KrutiDevConverterService::krutiToUnicode($subj);
            return $uni !== '' ? $uni : $subj;
        }
        return $subj;
    }

    /**
     * Categorized canonical placeholder keys for clean UI display.
     *
     * @return array<string, array<int, array{key: string, label: string}>>
     */
    public static function canonicalPlaceholdersCategorized(): array
    {
        return [
            'Borrower & Contact' => [
                ['key' => 'name', 'label' => 'Borrower Name'],
                ['key' => 'hindi_name', 'label' => 'Borrower Name (Hindi)'],
                ['key' => 'prop_name', 'label' => 'Proprietor Name'],
                ['key' => 'father_name', 'label' => "Father's Name"],
                ['key' => 'relation_to_father', 'label' => 'Relation (S/o, W/o)'],
                ['key' => 'phone', 'label' => 'Mobile / Phone'],
                ['key' => 'email', 'label' => 'Email Address'],
                ['key' => 'address', 'label' => 'Address'],
                ['key' => 'city', 'label' => 'City'],
                ['key' => 'pincode', 'label' => 'Pincode'],
                ['key' => 'prop_address', 'label' => 'Proprietor Address'],
            ],
            'Loan & Financials' => [
                ['key' => 'account_number', 'label' => 'Loan Account Number'],
                ['key' => 'loan_amount', 'label' => 'Sanctioned Loan Amount'],
                ['key' => 'loan_amount_in_words', 'label' => 'Loan Amount (in words)'],
                ['key' => 'outstanding_amount', 'label' => 'Outstanding Balance'],
                ['key' => 'outstanding_amount_in_words', 'label' => 'Outstanding (in words)'],
                ['key' => 'closure_amount', 'label' => 'Net Closure / Settlement Amount'],
                ['key' => 'closure_amount_in_words', 'label' => 'Closure (in words)'],
                ['key' => 'ptp_amount', 'label' => 'PTP Amount'],
                ['key' => 'ptp_amount_in_words', 'label' => 'PTP (in words)'],
                ['key' => 'product_type', 'label' => 'Product / Loan Type'],
                ['key' => 'account_type', 'label' => 'Account Type'],
                ['key' => 'irac', 'label' => 'IRAC Status'],
                ['key' => 'status', 'label' => 'Lead Status'],
                ['key' => 'source', 'label' => 'Lead Source'],
            ],
            'Dates' => [
                ['key' => 'sencation_date', 'label' => 'Sanction Date'],
                ['key' => 'npa_date', 'label' => 'NPA Date'],
                ['key' => 'closure_date', 'label' => 'Closure Date'],
                ['key' => 'previous_notice_date', 'label' => 'Previous Notice Date'],
                ['key' => 'mediation_date', 'label' => 'Mediation / Lok Adalat Date'],
                ['key' => 'next_follow_up_at', 'label' => 'Next Follow-up Date'],
                ['key' => 'today', 'label' => 'Current / Notice Date'],
            ],
            'Agriculture / KCC' => [
                ['key' => 'tehsil', 'label' => 'Tehsil / Taluka'],
                ['key' => 'jamabandi', 'label' => 'Jamabandi'],
                ['key' => 'land_khata_no', 'label' => 'Land Khata No.'],
                ['key' => 'khasra_no', 'label' => 'Khasra No.'],
                ['key' => 'total_area', 'label' => 'Total Area / Rakba'],
                ['key' => 'co_borrower_name', 'label' => 'Co-Borrower / Guarantor'],
                ['key' => 'legal_heirs', 'label' => 'Legal Heirs (L/H)'],
            ],
            'Bank & Branch' => [
                ['key' => 'bank_name', 'label' => 'Bank Name'],
                ['key' => 'branch_name', 'label' => 'Branch Name'],
                ['key' => 'branch_manager', 'label' => 'Branch Manager Name'],
                ['key' => 'branch_phone', 'label' => 'Branch Phone'],
                ['key' => 'branch_email', 'label' => 'Branch Email'],
                ['key' => 'region', 'label' => 'Region'],
            ],
            'Company & Notice' => [
                ['key' => 'serial_number', 'label' => 'Notice Serial Number'],
                ['key' => 'company_name', 'label' => 'Advocate / Company Name'],
                ['key' => 'company_phone', 'label' => 'Advocate / Company Phone'],
                ['key' => 'company_address', 'label' => 'Advocate / Office Address'],
                ['key' => 'subject', 'label' => 'Notice Subject'],
                ['key' => 'notes', 'label' => 'Lead Notes'],
            ],
        ];
    }

    /**
     * Clean, deduplicated list of canonical placeholder keys for UI creation/updating.
     *
     * @return array<int, string>
     */
    public static function canonicalPlaceholderKeys(): array
    {
        $keys = [];
        foreach (self::canonicalPlaceholdersCategorized() as $group) {
            foreach ($group as $item) {
                $keys[] = $item['key'];
            }
        }

        return array_values(array_unique($keys));
    }

    /**
     * Comprehensive placeholder keys list including legacy backward-compatible aliases.
     *
     * @return array<int, string>
     */
    public static function placeholderKeys(): array
    {
        return [
            // Lead Primary & Identification Columns
            'id', 'lead_id', 'name', 'customer_name', 'borrower_name', 'hindi_name',
            'father_name', 'relation_to_father', 'relation', 'relative_type',
            'account_number', 'account_no', 'loan_account_number', 'loan_account_no', 'acc_number', 'acc_no',
            'phone', 'mobile_number', 'mobile_no', 'mobile', 'contact_number', 'contact_no', 'email',

            // Address & Location Columns
            'address', 'customer_address', 'city', 'district', 'state', 'pincode', 'pin_code',
            'prop_name', 'property_name', 'proprietor_name', 'prop_address', 'property_address',

            // Bank, Branch & Region Relations
            'bank_name', 'branch', 'branch_name', 'branch_id', 'branch_manager', 'branch_manager_name',
            'manager_name', 'branch_phone', 'branch_contact', 'branch_contact_number',
            'branch_email', 'branch_email_id', 'region', 'region_id',

            // Legal Notice & Multi-Type Notice Fields
            'co_borrower', 'co_borrower_name', 'guarantor', 'legal_heirs', 'lh', 'l_h',
            'tehsil', 'taluka', 'jamabandi', 'land_khata_no', 'khata_no', 'khewat_no',
            'khasra_no', 'khasra', 'total_area', 'area', 'rakba',
            'previous_notice_date', 'date_of_previous_notice', 'last_notice_date',
            'mediation_date', 'date_of_mediation', 'lok_adalat_date', 'pla_date',

            // Loan & Financial Columns
            'loan_amount', 'sanctioned_amount', 'sanction_amount', 'sencation_amount',
            'loan_amount_hindi', 'loan_amount_english', 'loan_amount_in_words',
            'outstanding_amount', 'outstanding_amount_hindi', 'outstanding_amount_english', 'outstanding_amount_in_words',
            'closure_amount', 'net_closure', 'closure_amount_hindi', 'closure_amount_english', 'closure_amount_in_words',
            'ptp_amount', 'ptp_amount_hindi', 'ptp_amount_english', 'ptp_amount_in_words',
            'product_type', 'product_name', 'product', 'account_type', 'irac', 'status', 'source',

            // Key Dates & Scheduling
            'sencation_date', 'sanction_date', 'sanctioned_date', 'npa_date', 'date_of_npa',
            'closure_date', 'next_follow_up_at',

            // Notes & Status
            'notes', 'is_active', 'created_at', 'updated_at', 'deleted_at',

            // Notice & Company Information
            'date', 'current_date', 'today', 'as_on_date', 'statement_date',
            'serial_number', 'serial_no', 'company_name', 'company_phone', 'company_address', 'subject',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Complete sample placeholder data for standalone preview & testing.
     *
     * @return array<string, string>
     */
    public static function sampleData(?bool $isHindi = false): array
    {
        if ($isHindi) {
            return [
                'id' => '1001',
                'lead_id' => '1001',
                'name' => 'राकेश कुमार शर्मा',
                'customer_name' => 'राकेश कुमार शर्मा',
                'borrower_name' => 'राकेश कुमार शर्मा',
                'hindi_name' => 'राकेश कुमार शर्मा',
                'father_name' => 'बाबू लाल शर्मा',
                'relation_to_father' => 'पुत्र',
                'relation' => 'पुत्र',
                'relative_type' => 'पुत्र',
                'phone' => '9876543210',
                'mobile_number' => '9876543210',
                'mobile_no' => '9876543210',
                'mobile' => '9876543210',
                'contact_number' => '9876543210',
                'contact_no' => '9876543210',
                'account_number' => '40883047988',
                'account_no' => '40883047988',
                'loan_account_number' => '40883047988',
                'loan_account_no' => '40883047988',
                'acc_number' => '40883047988',
                'acc_no' => '40883047988',
                'email' => 'rakesh.sharma@example.com',
                'loan_amount' => '5,00,000.00',
                'sanctioned_amount' => '5,00,000.00',
                'sanction_amount' => '5,00,000.00',
                'sencation_amount' => '5,00,000.00',
                'loan_amount_hindi' => 'पांच लाख रुपये',
                'loan_amount_english' => 'Five Lakh Rupees',
                'loan_amount_in_words' => 'पांच लाख रुपये',
                'outstanding_amount' => '3,45,200.00',
                'outstanding_amount_hindi' => 'तीन लाख पैंतालीस हजार दो सौ रुपये',
                'outstanding_amount_english' => 'Three Lakh Forty Five Thousand Two Hundred Rupees',
                'outstanding_amount_in_words' => 'तीन लाख पैंतालीस हजार दो सौ रुपये',
                'closure_amount' => '2,80,000.00',
                'net_closure' => '2,80,000.00',
                'closure_amount_hindi' => 'दो लाख अस्सी हजार रुपये',
                'closure_amount_english' => 'Two Lakh Eighty Thousand Rupees',
                'closure_amount_in_words' => 'दो लाख अस्सी हजार रुपये',
                'ptp_amount' => '50,000.00',
                'ptp_amount_hindi' => 'पचास हजार रुपये',
                'ptp_amount_english' => 'Fifty Thousand Rupees',
                'ptp_amount_in_words' => 'पचास हजार रुपये',
                'status' => 'सक्रिय',
                'source' => 'प्रत्यक्ष',
                'product_type' => 'कृषि ऋण (KCC)',
                'product_name' => 'कृषि ऋण (KCC)',
                'product' => 'कृषि ऋण (KCC)',
                'account_type' => 'KCC',
                'irac' => 'NPA-D1',
                'sencation_date' => '15/03/2021',
                'sanction_date' => '15/03/2021',
                'sanctioned_date' => '15/03/2021',
                'npa_date' => '31/03/2023',
                'date_of_npa' => '31/03/2023',
                'closure_date' => '31/12/2026',
                'bank_name' => 'भारतीय स्टेट बैंक',
                'branch' => 'मुख्य शाखा बीकानेर',
                'branch_name' => 'मुख्य शाखा बीकानेर',
                'branch_id' => '101',
                'branch_manager' => 'दिनेश कुमार अग्रवाल',
                'branch_manager_name' => 'दिनेश कुमार अग्रवाल',
                'manager_name' => 'दिनेश कुमार अग्रवाल',
                'branch_phone' => '0151-2223344',
                'branch_contact' => '0151-2223344',
                'branch_contact_number' => '0151-2223344',
                'branch_email' => 'sbi.bikaner@sbi.co.in',
                'branch_email_id' => 'sbi.bikaner@sbi.co.in',
                'region' => 'बीकानेर मंडल',
                'region_id' => '12',
                'co_borrower' => 'सुनीता देवी',
                'co_borrower_name' => 'सुनीता देवी',
                'guarantor' => 'सुनीता देवी',
                'legal_heirs' => 'सुनीता देवी (पत्नी), अमित शर्मा (पुत्र)',
                'lh' => 'सुनीता देवी (पत्नी), अमित शर्मा (पुत्र)',
                'l_h' => 'सुनीता देवी (पत्नी), अमित शर्मा (पुत्र)',
                'tehsil' => 'बीकानेर',
                'taluka' => 'बीकानेर',
                'jamabandi' => 'वर्ष 2020-2024',
                'land_khata_no' => '142/58',
                'khata_no' => '142/58',
                'khewat_no' => '142/58',
                'khasra_no' => '210/1, 210/2',
                'khasra' => '210/1, 210/2',
                'total_area' => '5.25 हेक्टेयर',
                'area' => '5.25 हेक्टेयर',
                'rakba' => '5.25 हेक्टेयर',
                'previous_notice_date' => '10/01/2024',
                'date_of_previous_notice' => '10/01/2024',
                'last_notice_date' => '10/01/2024',
                'mediation_date' => '15/12/2026',
                'date_of_mediation' => '15/12/2026',
                'lok_adalat_date' => '15/12/2026',
                'pla_date' => '15/12/2026',
                'address' => 'वार्ड नं. 14, स्टेशन रोड',
                'customer_address' => 'वार्ड नं. 14, स्टेशन रोड',
                'city' => 'बीकानेर',
                'district' => 'बीकानेर',
                'state' => 'राजस्थान',
                'pincode' => '334001',
                'pin_code' => '334001',
                'prop_name' => 'मेसर्स शर्मा कृषि फार्म',
                'property_name' => 'मेसर्स शर्मा कृषि फार्म',
                'proprietor_name' => 'मेसर्स शर्मा कृषि फार्म',
                'prop_address' => 'स्टेशन रोड, बीकानेर 334001',
                'property_address' => 'स्टेशन रोड, बीकानेर 334001',
                'notes' => 'नियमित संपर्क में, एकमुश्त समझौते (OTS) हेतु इच्छुक',
                'next_follow_up_at' => '10/12/2026 11:00 AM',
                'is_active' => 'सक्रिय',
                'created_at' => '01/01/2024',
                'updated_at' => '30/11/2026',
                'deleted_at' => 'N/A',
                'date' => now()->format('d/m/Y'),
                'current_date' => now()->format('d/m/Y'),
                'today' => now()->format('d/m/Y'),
                'statement_date' => now()->format('d/m/Y'),
                'as_on_date' => now()->format('d/m/Y'),
                'serial_number' => (string) now()->timestamp,
                'serial_no' => (string) now()->timestamp,
                'company_name' => 'अधिवक्ता एवं विधिक सलाहकार कार्यालय',
                'company_phone' => '+91 94140 12345',
                'company_address' => 'कोर्ट परिसर, बीकानेर (राजस्थान) 334001',
            ];
        }

        return [
            'id' => '1001',
            'lead_id' => '1001',
            'name' => 'Rakesh Kumar Sharma',
            'customer_name' => 'Rakesh Kumar Sharma',
            'borrower_name' => 'Rakesh Kumar Sharma',
            'hindi_name' => 'राकेश कुमार शर्मा',
            'father_name' => 'Babu Lal Sharma',
            'relation_to_father' => 'S/o',
            'relation' => 'S/o',
            'relative_type' => 'S/o',
            'phone' => '9876543210',
            'mobile_number' => '9876543210',
            'mobile_no' => '9876543210',
            'mobile' => '9876543210',
            'contact_number' => '9876543210',
            'contact_no' => '9876543210',
            'account_number' => '40883047988',
            'account_no' => '40883047988',
            'loan_account_number' => '40883047988',
            'loan_account_no' => '40883047988',
            'acc_number' => '40883047988',
            'acc_no' => '40883047988',
            'email' => 'rakesh.sharma@example.com',
            'loan_amount' => '5,00,000.00',
            'sanctioned_amount' => '5,00,000.00',
            'sanction_amount' => '5,00,000.00',
            'sencation_amount' => '5,00,000.00',
            'loan_amount_hindi' => 'पांच लाख रुपये',
            'loan_amount_english' => 'Five Lakh Rupees',
            'loan_amount_in_words' => 'Five Lakh Rupees',
            'outstanding_amount' => '3,45,200.00',
            'outstanding_amount_hindi' => 'तीन लाख पैंतालीस हजार दो सौ रुपये',
            'outstanding_amount_english' => 'Three Lakh Forty Five Thousand Two Hundred Rupees',
            'outstanding_amount_in_words' => 'Three Lakh Forty Five Thousand Two Hundred Rupees',
            'closure_amount' => '2,80,000.00',
            'net_closure' => '2,80,000.00',
            'closure_amount_hindi' => 'दो लाख अस्सी हजार रुपये',
            'closure_amount_english' => 'Two Lakh Eighty Thousand Rupees',
            'closure_amount_in_words' => 'Two Lakh Eighty Thousand Rupees',
            'ptp_amount' => '50,000.00',
            'ptp_amount_hindi' => 'पचास हजार रुपये',
            'ptp_amount_english' => 'Fifty Thousand Rupees',
            'ptp_amount_in_words' => 'Fifty Thousand Rupees',
            'status' => 'Active',
            'source' => 'Direct',
            'product_type' => 'Agriculture / KCC',
            'product_name' => 'Agriculture / KCC',
            'product' => 'Agriculture / KCC',
            'account_type' => 'KCC',
            'irac' => 'NPA-D1',
            'sencation_date' => '15/03/2021',
            'sanction_date' => '15/03/2021',
            'sanctioned_date' => '15/03/2021',
            'npa_date' => '31/03/2023',
            'date_of_npa' => '31/03/2023',
            'closure_date' => '31/12/2026',
            'bank_name' => 'State Bank of India',
            'branch' => 'Main Branch Bikaner',
            'branch_name' => 'Main Branch Bikaner',
            'branch_id' => '101',
            'branch_manager' => 'Dinesh Kumar Agarwal',
            'branch_manager_name' => 'Dinesh Kumar Agarwal',
            'manager_name' => 'Dinesh Kumar Agarwal',
            'branch_phone' => '0151-2223344',
            'branch_contact' => '0151-2223344',
            'branch_contact_number' => '0151-2223344',
            'branch_email' => 'sbi.bikaner@sbi.co.in',
            'branch_email_id' => 'sbi.bikaner@sbi.co.in',
            'region' => 'Bikaner Region',
            'region_id' => '12',
            'co_borrower' => 'Sunita Devi',
            'co_borrower_name' => 'Sunita Devi',
            'guarantor' => 'Sunita Devi',
            'legal_heirs' => 'Sunita Devi (Wife), Amit Sharma (Son)',
            'lh' => 'Sunita Devi (Wife), Amit Sharma (Son)',
            'l_h' => 'Sunita Devi (Wife), Amit Sharma (Son)',
            'tehsil' => 'Bikaner',
            'taluka' => 'Bikaner',
            'jamabandi' => 'Year 2020-2024',
            'land_khata_no' => '142/58',
            'khata_no' => '142/58',
            'khewat_no' => '142/58',
            'khasra_no' => '210/1, 210/2',
            'khasra' => '210/1, 210/2',
            'total_area' => '5.25 Hectares',
            'area' => '5.25 Hectares',
            'rakba' => '5.25 Hectares',
            'previous_notice_date' => '10/01/2024',
            'date_of_previous_notice' => '10/01/2024',
            'last_notice_date' => '10/01/2024',
            'mediation_date' => '15/12/2026',
            'date_of_mediation' => '15/12/2026',
            'lok_adalat_date' => '15/12/2026',
            'pla_date' => '15/12/2026',
            'address' => 'Ward No. 14, Station Road',
            'customer_address' => 'Ward No. 14, Station Road',
            'city' => 'Bikaner',
            'district' => 'Bikaner',
            'state' => 'Rajasthan',
            'pincode' => '334001',
            'pin_code' => '334001',
            'prop_name' => 'M/S Sharma Agricultural Farm',
            'property_name' => 'M/S Sharma Agricultural Farm',
            'proprietor_name' => 'M/S Sharma Agricultural Farm',
            'prop_address' => 'Station Road, Bikaner 334001',
            'property_address' => 'Station Road, Bikaner 334001',
            'notes' => 'In regular touch, interested in One Time Settlement (OTS)',
            'next_follow_up_at' => '10/12/2026 11:00 AM',
            'is_active' => 'Active',
            'created_at' => '01/01/2024',
            'updated_at' => '30/11/2026',
            'deleted_at' => 'N/A',
            'date' => now()->format('d/m/Y'),
            'current_date' => now()->format('d/m/Y'),
            'today' => now()->format('d/m/Y'),
            'statement_date' => now()->format('d/m/Y'),
            'as_on_date' => now()->format('d/m/Y'),
            'serial_number' => (string) now()->timestamp,
            'serial_no' => (string) now()->timestamp,
            'company_name' => 'Advocate & Legal Associates',
            'company_phone' => '+91 94140 12345',
            'company_address' => 'Court Complex, Bikaner (Raj.) 334001',
        ];
    }

    /**
     * Resolves replacement key-value pairs for template rendering.
     * Supports passing custom associative data or defaults to realistic sampleData.
     *
     * @param  array<string, mixed>|object|null  $data
     * @return array<string, string>
     */
    public static function replacementsFor(mixed $data = null, ?self $template = null): array
    {
        $isHindi = (bool) (
            ($template?->is_hindi ?? false) ||
            ($template && (
                preg_match('/[\x{0900}-\x{097F}]/u', ($template->subject ?? '') . ($template->name ?? '')) ||
                self::isKrutiDevContent(($template->subject ?? '') . ($template->name ?? ''))
            ))
        );

        $replacements = self::sampleData($isHindi);

        if ($data !== null) {
            $dataArr = is_array($data) ? $data : (method_exists($data, 'toArray') ? $data->toArray() : (array) $data);
            foreach ($dataArr as $k => $v) {
                if ($v !== null && (is_string($v) || is_numeric($v))) {
                    $replacements[strtolower((string) $k)] = (string) $v;
                }
            }
        }

        // Digits must strictly remain English digits (0-9) across all Hindi and English notices
        foreach ($replacements as $key => $val) {
            if (is_string($val)) {
                $replacements[$key] = str_replace(
                    ['०', '१', '२', '३', '४', '५', '६', '७', '८', '९'],
                    ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
                    $val
                );
            }
        }

        return $replacements;
    }

    public function renderSubject(mixed $data = null): string
    {
        $isKruti = self::isKrutiDevContent($this->subject);

        return self::fillPlaceholders($this->subject ?? '', self::replacementsFor($data, $this), $isKruti);
    }

    public function renderBody(mixed $data = null): string
    {
        $isKruti = self::isKrutiDevContent($this->body);
        $replacements = self::replacementsFor($data, $this);
        $replacements['subject'] = $this->renderSubject($data);

        return self::fillPlaceholders($this->body ?? '', $replacements, $isKruti);
    }

    /**
     * @param  array<string, string>  $replacements
     */
    public static function fillPlaceholders(string $text, array $replacements, ?bool $isKrutiDev = null): string
    {
        $isKrutiDev ??= self::isKrutiDevContent($text);

        if ($isKrutiDev) {
            foreach ($replacements as $key => $val) {
                if (is_string($val) && preg_match('/[\x{0900}-\x{097F}]/u', $val)) {
                    $replacements[$key] = \App\Services\KrutiDevConverterService::unicodeToKruti($val);
                }
            }
        }

        // Remington Devanagari character to ASCII English key mapping
        $remingtonToAscii = [
            'क्ष' => '{', 'द्व' => '}', 'ं' => 'a', 'इ' => 'b', 'ब' => 'c', 'क' => 'd',
            'म' => 'e', 'ि' => 'f', 'ह' => 'g', 'ी' => 'h', 'प' => 'i', 'र' => 'j',
            'ा' => 'k', 'स' => 'l', 'उ' => 'm', 'द' => 'n', 'व' => 'o', 'च' => 'p',
            'ु' => 'q', 'त' => 'r', 'े' => 's', 'ज' => 't', 'न' => 'u', 'अ' => 'v',
            'ू' => 'w', 'ग' => 'x', 'ल' => 'y', '्र' => 'z', 'ऋ' => '_', 'ख्' => '[',
            ',' => ']', '-' => '-',
        ];

        $asciiToRemington = [
            '{' => 'क्ष', '}' => 'द्व', 'a' => 'ं', 'b' => 'इ', 'c' => 'ब', 'd' => 'क',
            'e' => 'म', 'f' => 'ि', 'g' => 'ह', 'h' => 'ी', 'i' => 'प', 'j' => 'र',
            'k' => 'ा', 'l' => 'स', 'm' => 'उ', 'n' => 'द', 'o' => 'व', 'p' => 'च',
            'q' => 'ु', 'r' => 'त', 's' => 'े', 't' => 'ज', 'u' => 'न', 'v' => 'अ',
            'w' => 'ू', 'x' => 'ग', 'y' => 'ल', 'z' => '्र', '_' => 'ऋ', '[' => 'ख्',
            ']' => ',', '-' => '-',
        ];

        $normalizeKey = function (string $key): string {
            $k = strtolower(trim($key));
            return match ($k) {
                'account_no', 'loan_account_no', 'loan_account_number', 'acc_no', 'acc_number' => 'account_number',
                'mobile', 'mobile_no', 'contact_number', 'contact_no' => 'phone',
                'customer_name', 'lead_name' => 'name',
                'property_name' => 'prop_name',
                'property_address' => 'prop_address',
                'customer_address', 'lead_address' => 'address',
                'pin_code' => 'pincode',
                'dist', 'city_name' => 'district',
                'branch_manager_name', 'manager_name' => 'branch_manager',
                'branch_contact', 'branch_contact_number' => 'branch_phone',
                'branch_email_id' => 'branch_email',
                'co_borrower_name', 'guarantor' => 'co_borrower',
                'lh', 'l_h' => 'legal_heirs',
                'taluka' => 'tehsil',
                'khata_no', 'khewat_no' => 'land_khata_no',
                'khasra' => 'khasra_no',
                'area', 'rakba' => 'total_area',
                'date_of_previous_notice', 'last_notice_date' => 'previous_notice_date',
                'date_of_mediation', 'lok_adalat_date', 'pla_date' => 'mediation_date',
                default => $k,
            };
        };

        // 1. Direct replacement for known Remington-typed placeholder patterns
        foreach (array_keys($replacements) as $origKey) {
            $rem = '';
            for ($i = 0; $i < strlen($origKey); $i++) {
                $ch = strtolower($origKey[$i]);
                $rem .= $asciiToRemington[$ch] ?? $ch;
            }
            if ($rem !== $origKey) {
                $val = (string) $replacements[$origKey];
                $text = str_replace([
                    'क्षक्ष' . $rem . 'द्वद्व',
                    '{{' . $rem . '}}',
                    '[[' . $rem . ']]',
                    'क्ष' . $rem . 'द्व',
                    '{' . $rem . '}',
                    '[' . $rem . ']',
                ], $val, $text);
            }
        }

        // Explicit direct replacement for account_number variations
        $accVariants = [];
        foreach (['account_number', 'account_no', 'loan_account_no', 'loan_account_number', 'acc_no', 'acc_number'] as $accKey) {
            $rem = '';
            for ($i = 0; $i < strlen($accKey); $i++) {
                $ch = strtolower($accKey[$i]);
                $rem .= $asciiToRemington[$ch] ?? $ch;
            }
            $accVariants[] = 'क्षक्ष' . $rem . 'द्वद्व';
            $accVariants[] = '{{' . $rem . '}}';
            $accVariants[] = '[[' . $rem . ']]';
            $accVariants[] = 'क्ष' . $rem . 'द्व';
            $accVariants[] = '{' . $rem . '}';
            $accVariants[] = '[' . $rem . ']';
            $accVariants[] = 'क्षक्ष' . $rem;
            $accVariants[] = 'क्ष' . $rem;
            $accVariants[] = $rem . 'द्वद्व';
            $accVariants[] = $rem . 'द्व';
        }
        usort($accVariants, fn ($a, $b) => mb_strlen($b) <=> mb_strlen($a));
        $val = (string) ($replacements['account_number'] ?? '');
        if ($val !== '') {
            $text = str_replace($accVariants, $val, $text);
        }

        // Explicit direct replacement for phone and mobile variations
        $phoneVariants = [];
        foreach (['phone', 'mobile', 'mobile_no', 'mobile_number', 'contact_no', 'contact_number'] as $phKey) {
            $rem = '';
            for ($i = 0; $i < strlen($phKey); $i++) {
                $ch = strtolower($phKey[$i]);
                $rem .= $asciiToRemington[$ch] ?? $ch;
            }
            $phoneVariants[] = 'क्षक्ष' . $rem . 'द्वद्व';
            $phoneVariants[] = '{{' . $rem . '}}';
            $phoneVariants[] = '[[' . $rem . ']]';
            $phoneVariants[] = 'क्ष' . $rem . 'द्व';
            $phoneVariants[] = '{' . $rem . '}';
            $phoneVariants[] = '[' . $rem . ']';
            $phoneVariants[] = 'क्षक्ष' . $rem;
            $phoneVariants[] = 'क्ष' . $rem;
            $phoneVariants[] = $rem . 'द्वद्व';
            $phoneVariants[] = $rem . 'द्व';
        }
        usort($phoneVariants, fn ($a, $b) => mb_strlen($b) <=> mb_strlen($a));
        $valPhone = (string) ($replacements['phone'] ?? '—');
        if ($valPhone !== '') {
            $text = str_replace($phoneVariants, $valPhone, $text);
        }

        // 2. Universal regex for double and single curly braces, Remington braces, and brackets
        $result = (string) preg_replace_callback(
            '/(?:\{\{|क्षक्ष|\[\[|\{|क्ष|\[)\s*([a-z0-9_ंइबकमपहिरसउदवचुतेजनअूगलऋ\-]+)\s*(?:\}\}|द्वद्व|\]\]|\}|द्व|\])/ui',
            function (array $matches) use ($replacements, $remingtonToAscii, $normalizeKey) {
                $raw = trim($matches[1]);
                $clean = strtolower($raw);

                // If pure ASCII
                if (preg_match('/^[a-z0-9_]+$/i', $clean)) {
                    $key = $normalizeKey($clean);
                    return $replacements[$key] ?? ($replacements[$clean] ?? $matches[0]);
                }

                // Decode Remington Devanagari chars to ASCII
                $decoded = '';
                $chars = mb_str_split($clean);
                foreach ($chars as $ch) {
                    $decoded .= $remingtonToAscii[$ch] ?? $ch;
                }
                $key = $normalizeKey(trim($decoded));

                return $replacements[$key] ?? ($replacements[trim($decoded)] ?? $matches[0]);
            },
            $text,
        );

        // Digits must strictly remain English digits (0-9) everywhere in both Hindi and English notices
        return self::cleanNumbersAndRemington($result);
    }

    /**
     * Clean and normalize numbers, amounts, dates, and Remington typewriter artifacts.
     */
    public static function cleanNumbersAndRemington(string $text): string
    {
        // 0. Strip missing glyph boxes and raw ₹ symbols
        $text = preg_replace('/(रू\.|रु\.|रुपये|राशि)\s*(?:₹|रुपये|[□\x{25A0}-\x{25FF}\x{FFF0}-\x{FFFF}])+\s*/u', '$1 ', $text);
        $text = preg_replace('/[□\x{25A0}-\x{25FF}\x{FFF0}-\x{FFFF}]+\s*/u', '', $text);
        $text = preg_replace('/₹\s*/u', '', $text);
        $text = preg_replace('/(रू\.|रु\.|रुपये|राशि)\s{2,}/u', '$1 ', $text);

        // 1. Remove empty spans that only wrap stray '{' or '[' before other spans or digits
        $text = preg_replace(
            '/<span\b[^>]*>\s*[\[\{]+\s*<\/span>(?:\s*|&nbsp;)*(?=<[^>]+>|\d)/ui',
            '',
            $text
        );

        // 1a. Strip ANY stray Remington opening brace ('क्ष', 'क्ष्', '[', '{') directly attached to digits OR across HTML tags/spaces
        $text = preg_replace('/(?:क्ष[्\x{094D}]?)+(\d+)/u', '$1', $text);
        $text = preg_replace('/[\[\{]+(?:\s*|&nbsp;)*(<[^>]+>)*\s*(\d+)/u', '$1$2', $text);
        $text = preg_replace('/([:：—\-–\s]+)[\[\{]+(?:\s*|&nbsp;)*(<[^>]+>)*\s*(\d+)/u', '$1$2$3', $text);
        $text = preg_replace('/[\[\{]+(\d+)/u', '$1', $text);

        // 1b. Strip HTML-entity &amp; and raw & that Kruti Dev '&' key leaves before digits
        $text = preg_replace('/(?:&amp;|&)+(?:\s*|&nbsp;)*(<[^>]+>)*\s*(\d+)/u', '$1$2', $text);

        // 2. Strip ANY stray Remington closing brace ('द्व', 'द्व्') or brackets directly attached to digits or across closing tags
        $text = preg_replace('/(\d+)(?:द्व[्\x{094D}]?)+/u', '$1', $text);
        $text = preg_replace('/(\d+)\s*(<\/[^>]+>)*(?:\s*|&nbsp;)*[\]\}]+/u', '$1$2', $text);
        $text = preg_replace('/(\d+)[\]\}]+/u', '$1', $text);

        // 3. Normalize Devanagari numerals to English digits 0-9
        $text = str_replace(
            ['०', '१', '२', '३', '४', '५', '६', '७', '८', '९'],
            ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
            $text
        );

        // 4. Fix Remington-typed comma ('ए') between digits
        while (preg_match('/(\d)ए(\d)/u', $text)) {
            $text = preg_replace('/(\d)ए(\d)/u', '$1,$2', $text);
        }
        $text = preg_replace('/(\d+)ए(?=\s|[\d\-]|$|\b|<|[.,;:—–\r\n])/u', '$1,', $text);
        $text = preg_replace_callback(
            '/(?:[\x{0905}-\x{0939}\x{0958}-\x{0961}][\x{093E}-\x{094C}\x{0902}\x{0903}\x{094D}]*)+ए(?=\s|[\r\n<\.,;:—\-–]|$|\b)/u',
            function ($m) {
                $word = $m[0];
                if (preg_match('/(?:आ|ग|खा|दि|हु|चाहि|लि|न|भ|पि|कि|सो|रो|धो|लगा|बना|बता|पा|जा|ला|करा|दिखा|सुना|उठा|घटा|पहुंचा|पहना|चुका|लौटा|भुगता|बढ़ा|समझा|रखा|भेजा|स्वीकारा|दे|ले|रुप|रूप|मिला|भरा|दिखवा|बिका|कमा)ए$/u', $word)) {
                    return $word;
                }
                return mb_substr($word, 0, -1) . ',';
            },
            $text
        );

        // 5. Fix Remington-typed dot between digits
        while (preg_match('/(\d)ण[्\x{094D}]?(\d)/u', $text)) {
            $text = preg_replace('/(\d)ण[्\x{094D}]?(\d)/u', '$1.$2', $text);
        }

        // 6. Fix Remington-typed slash in dates or amounts
        while (preg_match('/(\d)ध[्\x{094D}]?(\d)/u', $text)) {
            $text = preg_replace('/(\d)ध[्\x{094D}]?(\d)/u', '$1/$2', $text);
        }
        $text = preg_replace('/(\d+)ध[्\x{094D}]?\-/u', '$1/-', $text);
        $text = preg_replace('/(\d+)\/[–—]/u', '$1/-', $text);

        // 7. Fix trailing dot-dash or decimals
        $text = preg_replace('/(\d+)ण[्\x{094D}]?(00|\-|\/\-)/u', '$1.$2', $text);

        // 8. Fix "छह।", "छ।" or "छध्।" appearing where N/A was rendered
        $text = preg_replace('/(मोबाईल|मोबाइल|फ़ोन|फोन|सम्पर्क|संपर्क|Phone|Mobile)\s*(नं\.|नम्बर|नंबर|no\.|number)?\s*[:：—\-–ः]+\s*(?:छह|छ)[ध्\/\\]?[।\.\-]?\s*/ui', '$1 $2:— N/A ', $text);
        $text = preg_replace('/([:：—\-–ः]+)\s*(?:छह|छ)[ध्\/\\]?[।\.\-]/u', '$1 N/A', $text);
        $text = preg_replace('/(?<=\s)(?:छह|छ)[ध्\/\\][।\.\-](?=\s)/u', 'N/A', $text);
        $text = preg_replace('/(से\s*)(?:छह|छ)[।\.\-]?(\s*ऋण)/u', '${1}N/A${2}', $text);
        $text = preg_replace('/(दिनांक\s*)(?:छह|छ)[।\.\-]?(\s*(?:को|तक|\/|\b))/u', '${1}N/A${2}', $text);

        // 9. Eliminate duplicate currency prefixes
        $text = preg_replace('/(रू\.|रु\.|रुपये|राशि)\s*(?:₹|रुपये)\s*/u', '$1 ', $text);

        // 10. Clean Remington corrupted branch acronym
        $text = str_replace('।डब्ध', 'एडीबी', $text);

        // 11. Clean stray 'कृ', empty district dashes
        $text = preg_replace_callback('/((?:जिला|state|city|dist|district)\s*)?कृ\s*(?=\d)/ui', fn ($m) => !empty($m[1]) ? $m[1] : ' ', $text);
        $text = preg_replace('/कृ\s*(?=\d)/u', ' ', $text);
        $text = preg_replace('/((?:जिला|state|city|dist|district)\s*)[—\-–]+\s*(?=\d)/ui', '$1', $text);
        $text = preg_replace('/(^|[\s—\-–])[—\-–]+\s*(?=\d{6}\b)/u', '$1', $text);
        $text = preg_replace('/[—\-–]+\s*(?=\d{6}\b)/u', '', $text);

        // 12. Clean stray placeholder 'कृ' or 'क्ष्कृ' appearing where data is blank/N/A
        $text = preg_replace('/(?<=[:：—\-–])(?:क्ष्)?कृ(?![\x{0915}-\x{0939}\x{0902}-\x{0903}\x{094D}.।\d])/u', ' N/A', $text);
        $text = preg_replace('/(?:क्ष्)?(?<![\x{0915}-\x{0939}\x{0905}-\x{0914}\x{093E}-\x{094C}\x{0902}])कृ(?![\x{0915}-\x{0939}\x{0902}-\x{0903}\x{094D}.।\d])/u', 'N/A', $text);

        // 13. Clean placeholder em-dashes and hyphens
        $text = preg_replace('/(मोबाईल|मोबाइल|फ़ोन|फोन|सम्पर्क|संपर्क|Phone|Mobile)\s*(नं\.|नम्बर|नंबर|no\.|number)?\s*([:：]+[-—–]?)\s+[—–\-]+(?![\s]*\d)\s*/ui', '$1 $2$3 N/A ', $text);
        $text = preg_replace('/(रू\.\s*)[—–\-]+(?=\s*(?:\/\-|-|\b))/u', '${1}N/A', $text);
        $text = preg_replace('/(दिनांक\s*)[—–\-]+(?=\s*(?:को|तक|\/|\b))/u', '${1}N/A', $text);
        $text = preg_replace('/(\(अखरे\s*)[—–\-]+(?=\s*\))/u', '${1}N/A', $text);
        $text = preg_replace('/(से\s*)[—–\-]+(?=\s*ऋण)/u', '${1}N/A', $text);
        $text = preg_replace('/((?:खाता\s*संख्या|खाता)\s*[:：]+[-—–]?)\s+[—–\-]+(?![\s]*\d)\s*/u', '$1 N/A ', $text);
        $text = preg_replace('/—{2,}/u', '—', $text);

        // 14. Fix Remington typewriter ordinal corruption: 2दक -> 2nd
        $text = preg_replace('/(\d+)दक(?=[\s\r\n.,;:—–<>]|$)/u', '$1nd', $text);

        // 15. Fix Remington typewriter house number corruption: च्च च्न -> मकान नं.
        $text = preg_replace('/च्च\s*च्न(?:\s*नं\.?|\s*\.|\s*(?=\d)|\b)/u', 'मकान नं. ', $text);

        // 16. Ensure space between Hindi word and 6-digit pincode
        $text = preg_replace('/([\x{0900}-\x{097F}])(\d{6})(?=[^\d]|$)/u', '$1 $2', $text);

        // 17. Clean duplicate spaces before 6-digit pincode
        $text = preg_replace('/[ \t]{2,}(?=\d{6}\b)/u', ' ', $text);

        // 18. Fix common address typos: Wrad / ब्रद -> वार्ड
        $text = preg_replace('/(^|[\s—\-–])(?:Wrad|wrad|ब्रद)\s*(?=नं\.|नम्बर|नंबर|no\.)/ui', '$1वार्ड ', $text);

        return $text;
    }

    /**
     * Shield numbers, amounts, dates, and account numbers with sans-serif font
     * ONLY in HTML text nodes.
     */
    public static function shieldHtmlNumbers(string $html): string
    {
        $parts = preg_split('/(<[^>]+>)/u', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
        for ($i = 0; $i < count($parts); $i += 2) {
            $parts[$i] = preg_replace_callback(
                '/(?<![a-zA-Z0-9])(?:\d+(?:[.,\/\-]\d+)*(?:\/\-)?|N\/A|NA)(?![a-zA-Z0-9])/u',
                function ($m) {
                    return '<span class="num-shield" style="font-family: sans-serif, Arial !important;">' . $m[0] . '</span>';
                },
                $parts[$i]
            );
        }
        return implode('', $parts);
    }

    public static function sanitizeHtmlForPdf(string $html): string
    {
        // 1. Remove <thead> and </thead> tags to prevent mPDF TableHeaderFooter multi-page crash
        $html = preg_replace('/<\/?thead\b[^>]*>/i', '', $html);

        // 2. Convert <th> to <td style="font-weight:bold;">
        $html = preg_replace_callback('/<th\b([^>]*)>/i', function ($matches) {
            $attrs = $matches[1] ?? '';
            if (stripos($attrs, 'style=') !== false) {
                $attrs = preg_replace('/style=([\'"])/i', 'style=$1font-weight:bold; ', $attrs);
            } else {
                $attrs .= ' style="font-weight:bold;"';
            }
            return '<td' . $attrs . '>';
        }, $html);
        $html = preg_replace('/<\/th>/i', '</td>', $html);

        // 3. Normalize all Kruti Dev font-family declarations
        $html = preg_replace(
            '/font-family\s*:\s*[\'"]?[^;"]*?kruti[^;\"]*?(;\s*|(?=[\'"]))/i',
            'font-family: krutidev010, krutidev-010, krutidev, sans-serif; ',
            $html
        );

        // 4. Auto-detect Kruti Dev typewriter content
        if (\App\Services\KrutiDevConverterService::isKrutiDev($html)) {
            $html = preg_replace(
                '/(<span\b[^>]*?style=[\'"][^\'"]*?)font-family\s*:\s*(?![\'"]?\s*kruti)[^;\"]+;?/i',
                '$1',
                $html
            );

            $html = preg_replace_callback(
                '/<(p|div)\b([^>]*)>/i',
                function ($matches) {
                    $tag = $matches[1];
                    $attrs = $matches[2] ?? '';
                    if (stripos($attrs, 'font-family') === false) {
                        if (stripos($attrs, 'style=') !== false) {
                            $attrs = preg_replace('/style=([\'"])/i', 'style=$1font-family: krutidev010, krutidev-010, krutidev, sans-serif; ', $attrs);
                        } else {
                            $attrs .= ' style="font-family: krutidev010, krutidev-010, krutidev, sans-serif;"';
                        }
                    } elseif (preg_match('/font-family\s*:\s*(?![\'"]?\s*kruti)[^;\"]+/i', $attrs)) {
                        $attrs = preg_replace('/font-family\s*:\s*(?![\'"]?\s*kruti)[^;\"]+/i', 'font-family: krutidev010, krutidev-010, krutidev, sans-serif', $attrs);
                    }
                    return '<' . $tag . $attrs . '>';
                },
                $html
            );
        }

        $cleaned = self::cleanNumbersAndRemington($html);

        return self::shieldHtmlNumbers($cleaned);
    }

    public static function isKrutiDevContent(?string $text): bool
    {
        if ($text === null || $text === '') {
            return false;
        }

        if (preg_match('/font-family\s*:\s*[\'"]?[^;"]*?kruti/i', $text) || stripos($text, 'data-font="krutidev') !== false) {
            return true;
        }

        return \App\Services\KrutiDevConverterService::isKrutiDev($text);
    }
}
