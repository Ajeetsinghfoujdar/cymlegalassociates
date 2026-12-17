<?php

namespace Database\Seeders;

use App\Models\LegalService;
use App\Models\ServiceCategory;
use App\Models\ServiceSubCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LegalServiceCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            [
                'name' => 'Corporate Law',
                'slug' => 'corporate-law',
                'icon_key' => 'notary-attestation-assistance',
                'short_description' => 'Company registration, ROC & annual compliance, corporate advisory, M&A restructuring, and business agreements.',
                'sub_categories' => [
                    'Company Registration' => ['Private Limited Company Registration', 'Public Limited Company Registration', 'LLP Registration', 'OPC Registration'],
                    'Corporate Compliance' => ['ROC Filing', 'Annual Compliance', 'Director KYC', 'Board Meeting Compliance'],
                    'Corporate Advisory' => ['Corporate Legal Advisory', 'Corporate Governance', 'Due Diligence'],
                    'Business Restructuring' => ['Merger & Acquisition', 'Company Restructuring'],
                    'Business Agreements' => ['Shareholder Agreement', 'Joint Venture Agreement'],
                ],
            ],
            [
                'name' => 'Criminal Law',
                'slug' => 'criminal-law',
                'icon_key' => 'criminal-law',
                'short_description' => 'Strategic criminal defence, bail applications, FIR & police matters, trial & appellate representation.',
                'sub_categories' => [
                    'Criminal Defence' => ['Criminal Case Representation'],
                    'Bail Matters' => ['Regular Bail', 'Anticipatory Bail'],
                    'Police Matters' => ['FIR Registration Assistance', 'Police Complaint'],
                    'Criminal Litigation' => ['Criminal Trial', 'Criminal Appeal'],
                    'Cyber Crime' => ['Online Fraud Cases'],
                ],
            ],
            [
                'name' => 'Civil Law',
                'slug' => 'civil-law',
                'icon_key' => 'civil-law',
                'short_description' => 'Civil suit filing, money recovery suits, legal notices, injunctions, contract disputes, and civil appeals.',
                'sub_categories' => [
                    'Civil Litigation' => ['Civil Suit Filing'],
                    'Recovery Matters' => ['Money Recovery Suit'],
                    'Legal Notices' => ['Legal Notice Drafting'],
                    'Injunction Matters' => ['Temporary Injunction'],
                    'Contract Disputes' => ['Breach of Contract Cases'],
                    'Civil Appeals' => ['Civil Appeal Filing'],
                ],
            ],
            [
                'name' => 'Property & Real Estate Law',
                'slug' => 'property-revenue-matters',
                'icon_key' => 'property-revenue-matters',
                'short_description' => 'Sale deed registration, title verification, rent & lease drafting, land revenue records, and property litigation.',
                'sub_categories' => [
                    'Property Registration' => ['Sale Deed Registration'],
                    'Property Verification' => ['Property Title Verification'],
                    'Property Documentation' => ['Sale Deed Drafting'],
                    'Rental Agreements' => ['Rent Agreement Drafting'],
                    'Lease Agreements' => ['Lease Deed Drafting'],
                    'Property Disputes' => ['Property Litigation'],
                    'Land Matters' => ['Land Record Verification'],
                    'Real Estate Advisory' => ['Real Estate Legal Advisory'],
                ],
            ],
            [
                'name' => 'Family Law',
                'slug' => 'family-law',
                'icon_key' => 'family-law',
                'short_description' => 'Mutual & contested divorce, child custody, maintenance, domestic violence protection, and family settlements.',
                'sub_categories' => [
                    'Divorce Matters' => ['Mutual Consent Divorce', 'Contested Divorce'],
                    'Child Custody' => ['Child Custody Case'],
                    'Maintenance Matters' => ['Maintenance Application'],
                    'Domestic Violence' => ['Domestic Violence Case'],
                    'Marriage Matters' => ['Marriage Registration'],
                    'Family Disputes' => ['Family Dispute Resolution'],
                ],
            ],
            [
                'name' => 'Taxation Law',
                'slug' => 'taxation-law',
                'icon_key' => 'fraud-financial-disputes',
                'short_description' => 'GST registration & compliance, income tax advisory, tax notice replies, appeals, and dispute resolution.',
                'sub_categories' => [
                    'GST Services' => ['GST Registration', 'GST Legal Advisory'],
                    'GST Compliance' => ['GST Return Filing'],
                    'Income Tax' => ['Income Tax Advisory'],
                    'Tax Litigation' => ['Income Tax Appeal'],
                    'Tax Notices' => ['Tax Notice Reply'],
                    'Tax Disputes' => ['Tax Dispute Resolution'],
                ],
            ],
            [
                'name' => 'Labour & Employment Law',
                'slug' => 'labour-employment-law',
                'icon_key' => 'legal-documentation',
                'short_description' => 'Employment contracts, labour compliance, POSH advisory, HR consultation, and service law litigation.',
                'sub_categories' => [
                    'Labour Compliance' => ['Labour Law Compliance'],
                    'Employment Agreements' => ['Employment Contract Drafting'],
                    'Employee Disputes' => ['Employee Dispute Resolution'],
                    'Industrial Relations' => ['Industrial Dispute Cases'],
                    'Workplace Compliance' => ['POSH Compliance'],
                    'HR Legal Advisory' => ['HR Legal Consultation'],
                    'Service Matters' => ['Service Law Litigation'],
                ],
            ],
            [
                'name' => 'Intellectual Property Rights (IPR)',
                'slug' => 'intellectual-property-rights',
                'icon_key' => 'affidavit-certificate-assistance',
                'short_description' => 'Trademark filing & objection replies, copyright registration, patents, brand protection, and IP enforcement.',
                'sub_categories' => [
                    'Trademark' => ['Trademark Registration', 'Trademark Renewal', 'Trademark Objection Reply'],
                    'Copyright' => ['Copyright Registration'],
                    'Patent' => ['Patent Filing Assistance'],
                    'Brand Protection' => ['Brand Protection Advisory'],
                    'IP Litigation' => ['Intellectual Property Litigation'],
                ],
            ],
            [
                'name' => 'Banking & Finance Law',
                'slug' => 'banking-finance-law',
                'icon_key' => 'fraud-financial-disputes',
                'short_description' => 'Banking disputes, loan documentation, debt recovery, DRT representation, and SARFAESI legal assistance.',
                'sub_categories' => [
                    'Banking Disputes' => ['Banking Dispute Resolution'],
                    'Loan Matters' => ['Loan Documentation'],
                    'Debt Recovery' => ['Debt Recovery Cases'],
                    'DRT Matters' => ['DRT Case Representation'],
                    'SARFAESI Matters' => ['SARFAESI Legal Assistance'],
                    'Financial Advisory' => ['Financial Legal Advisory'],
                ],
            ],
            [
                'name' => 'Cyber Law',
                'slug' => 'cyber-law',
                'icon_key' => 'criminal-law',
                'short_description' => 'Cyber crime complaints, online financial fraud recovery, data protection, IT Act compliance, and digital evidence.',
                'sub_categories' => [
                    'Cyber Crime' => ['Cyber Crime Complaint'],
                    'Online Fraud' => ['Online Financial Fraud Cases'],
                    'Data Protection' => ['Data Protection Advisory'],
                    'IT Compliance' => ['IT Act Compliance'],
                    'Digital Evidence' => ['Digital Evidence Advisory'],
                    'Social Media' => ['Social Media Legal Disputes'],
                ],
            ],
            [
                'name' => 'Consumer Protection Law',
                'slug' => 'consumer-protection-law',
                'icon_key' => 'civil-law',
                'short_description' => 'Consumer commission complaints, product & service deficiency claims, refunds, and medical negligence.',
                'sub_categories' => [
                    'Consumer Complaints' => ['Consumer Complaint Filing'],
                    'Product Disputes' => ['Defective Product Claims'],
                    'Service Disputes' => ['Deficiency in Service Cases'],
                    'Refund Matters' => ['Refund Claim Assistance'],
                    'Consumer Litigation' => ['Consumer Court Representation'],
                    'Medical Negligence' => ['Medical Negligence Claims'],
                ],
            ],
            [
                'name' => 'Arbitration & Mediation',
                'slug' => 'arbitration-mediation',
                'icon_key' => 'legal-services',
                'short_description' => 'Domestic & international arbitration, commercial mediation, and structured out-of-court settlements.',
                'sub_categories' => [
                    'Arbitration' => ['Domestic Arbitration', 'International Arbitration'],
                    'Mediation' => ['Commercial Mediation'],
                    'Dispute Settlement' => ['Out-of-Court Settlement'],
                    'Commercial Disputes' => ['Commercial Dispute Resolution'],
                ],
            ],
            [
                'name' => 'Insolvency & Bankruptcy Law',
                'slug' => 'insolvency-bankruptcy-law',
                'icon_key' => 'property-revenue-matters',
                'short_description' => 'IBC advisory, NCLT representation, corporate insolvency resolution (CIRP), and liquidation proceedings.',
                'sub_categories' => [
                    'IBC Advisory' => ['IBC Legal Advisory'],
                    'NCLT Matters' => ['NCLT Representation'],
                    'Corporate Insolvency' => ['Corporate Insolvency Resolution'],
                    'Liquidation' => ['Liquidation Proceedings'],
                    'Bankruptcy' => ['Bankruptcy Legal Assistance'],
                ],
            ],
            [
                'name' => 'Immigration Law',
                'slug' => 'immigration-law',
                'icon_key' => 'immigration-services',
                'short_description' => 'Cross-border visa advisory, immigration compliance, citizenship applications, and immigration appeals.',
                'sub_categories' => [
                    'Visa Matters' => ['Visa Legal Advisory'],
                    'Immigration Compliance' => ['Immigration Compliance'],
                    'Citizenship Matters' => ['Citizenship Legal Assistance'],
                    'Foreign Nationals' => ['Foreign National Legal Assistance'],
                    'Immigration Appeals' => ['Immigration Appeal Assistance'],
                ],
            ],
            [
                'name' => 'Contract Law',
                'slug' => 'contract-law',
                'icon_key' => 'legal-documentation',
                'short_description' => 'Drafting, vetting, and dispute resolution for business, service, NDA, vendor, and franchise contracts.',
                'sub_categories' => [
                    'Business Agreements' => ['Business Agreement Drafting'],
                    'Service Agreements' => ['Service Agreement Drafting'],
                    'Confidentiality Agreements' => ['NDA Drafting'],
                    'Vendor Agreements' => ['Vendor Agreement Drafting'],
                    'Franchise Agreements' => ['Franchise Agreement Drafting'],
                    'Contract Review' => ['Contract Review & Vetting'],
                    'Contract Disputes' => ['Contract Dispute Resolution'],
                ],
            ],
        ];

        $catOrder = 1;
        foreach ($catalog as $catData) {
            $category = ServiceCategory::updateOrCreate(
                ['slug' => $catData['slug']],
                [
                    'name' => $catData['name'],
                    'icon_key' => $catData['icon_key'],
                    'short_description' => $catData['short_description'],
                    'overview_html' => '<p>CYM Legal Associates (Chavda • Yagnik • Modi) offers dedicated representation, structured documentation, and transparent CRM-tracked assistance under <strong>' . e($catData['name']) . '</strong>. Explore the specialized sub-categories below to connect immediately via WhatsApp or submit a tailored enquiry.</p>',
                    'faqs' => [
                        [
                            'question' => 'How do I initiate an enquiry for ' . $catData['name'] . '?',
                            'answer' => 'Click any sub-category or service listed below to choose direct WhatsApp consultation or submit our structured enquiry form.',
                        ],
                        [
                            'question' => 'Do you handle both domestic and NRI/international matters?',
                            'answer' => 'Yes. Our advocates coordinate domestic court appearances and documentation as well as NRI and cross-border legal requirements.',
                        ],
                    ],
                    'meta_title' => $catData['name'] . ' | CYM Legal Associates',
                    'meta_description' => $catData['short_description'],
                    'sort_order' => $catOrder++,
                    'is_active' => true,
                ]
            );

            $subOrder = 1;
            foreach ($catData['sub_categories'] as $subName => $services) {
                $subSlug = Str::slug($category->slug . '-' . $subName);
                $subCategory = ServiceSubCategory::updateOrCreate(
                    ['slug' => $subSlug],
                    [
                        'service_category_id' => $category->id,
                        'name' => $subName,
                        'description' => "Focused legal advisory, documentation, and representation for {$subName} under {$category->name}.",
                        'sort_order' => $subOrder++,
                        'is_active' => true,
                    ]
                );

                $svcOrder = 1;
                foreach ($services as $svcTitle) {
                    $svcSlug = Str::slug($subSlug . '-' . $svcTitle);
                    LegalService::updateOrCreate(
                        ['slug' => $svcSlug],
                        [
                            'service_category_id' => $category->id,
                            'service_sub_category_id' => $subCategory->id,
                            'title' => $svcTitle,
                            'short_description' => "Dedicated legal support for {$svcTitle} ({$subName} • {$category->name}).",
                            'content_html' => "<p>Our team at CYM Legal Associates assists individuals, NRIs, and businesses with <strong>{$svcTitle}</strong> under our {$category->name} ({$subName}) practice. Connect with our coordinator via WhatsApp or submit the enquiry form for checklist guidance and appointment scheduling.</p>",
                            'sort_order' => $svcOrder++,
                            'is_active' => true,
                        ]
                    );
                }
            }
        }
    }
}
