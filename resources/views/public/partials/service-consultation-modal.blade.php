@php
    $waDigits = preg_replace('/[^0-9]/', '', \App\Models\SiteSetting::firmWhatsapp());
@endphp

<!-- Sub-Category / Service Consultation Choice & Enquiry Modal -->
<div id="serviceConsultModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/70 p-4 backdrop-blur-xs" role="dialog" aria-modal="true" aria-labelledby="scModalTitle">
    <div class="w-full max-w-xl rounded-2xl bg-white shadow-2xl border border-stone-200 overflow-hidden">
        <!-- Header -->
        <div class="bg-navy-900 px-5 py-4 text-white border-b-2 border-gold-500 flex items-start justify-between gap-3">
            <div>
                <div id="scModalBreadcrumb" class="text-[11px] font-semibold uppercase tracking-wider text-gold-400"></div>
                <h3 id="scModalTitle" class="text-lg font-serif font-bold mt-0.5"></h3>
            </div>
            <button type="button" onclick="closeServiceConsultModal()" class="rounded-lg p-1.5 text-slate-300 hover:bg-white/10 hover:text-white transition" aria-label="Close">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Step 1: Choose WhatsApp or Enquiry Form -->
        <div id="scModalChoiceStep" class="p-6 space-y-5">
            <p id="scModalSummary" class="text-sm text-zinc-600 leading-relaxed"></p>

            <div class="rounded-xl bg-stone-50 border border-stone-200 p-4 space-y-3">
                <div class="text-xs font-bold uppercase tracking-wider text-navy-900">How would you like to connect with CYM Legal Associates?</div>

                <div class="grid sm:grid-cols-2 gap-3">
                    <a id="scWhatsappBtn"
                       href="https://wa.me/{{ $waDigits }}"
                       target="_blank"
                       rel="noopener"
                       class="flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700 transition text-center">
                        <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.531.078-1.203.109-1.938-.125-.453-.141-1.031-.344-1.766-.656-3.094-1.328-5.109-4.469-5.266-4.672-.156-.203-1.266-1.688-1.266-3.219s.797-2.281 1.078-2.594c.281-.313.609-.391.813-.391.203 0 .406.016.578.016.188 0 .438-.078.688.531.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.109.203-.156.344-.313.531-.156.188-.328.406-.469.547-.156.156-.313.328-.141.641.172.313.781 1.281 1.672 2.078 1.156 1.031 2.125 1.344 2.438 1.5.313.156.484.125.672-.078.188-.203.781-.906.984-1.219.203-.313.422-.266.703-.156.281.109 1.797.844 2.109 1 .313.156.516.234.594.359.078.125.078.734-.172 1.438z"/></svg>
                        <span>Contact on WhatsApp</span>
                    </a>

                    <button type="button"
                            onclick="showServiceEnquiryStep()"
                            class="btn-gold !rounded-xl !py-3 !px-4 flex items-center justify-center gap-2 text-sm shadow-sm">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>Open Enquiry Form</span>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between text-xs text-slate-500 pt-1">
                <span>Instant WhatsApp chat or CRM-tracked email enquiry</span>
                <a id="scFullPageEnquiryLink" href="{{ route('enquiry.create') }}" class="font-semibold text-navy-900 underline">Full Enquiry Page →</a>
            </div>
        </div>

        <!-- Step 2: Inline Pre-Filled Enquiry Form -->
        <div id="scModalFormStep" class="hidden p-5 sm:p-6 max-h-[80vh] overflow-y-auto space-y-4">
            <div class="flex items-center justify-between">
                <button type="button" onclick="showServiceChoiceStep()" class="text-xs font-semibold text-navy-900 underline">← Back to Options</button>
                <a id="scModalAltWhatsapp" href="https://wa.me/{{ $waDigits }}" target="_blank" class="text-xs font-semibold text-emerald-700 underline">Or Chat on WhatsApp →</a>
            </div>

            <form method="POST" action="{{ route('enquiry.store') }}" class="space-y-3 text-sm">
                @csrf
                <input type="hidden" name="source_page" value="{{ url()->current() }}">
                <input type="hidden" id="scFormServiceRequired" name="service_required" value="">
                <input type="hidden" id="scFormEnquiryCategory" name="enquiry_category" value="">
                <input type="hidden" name="preferred_language" value="en">

                <div class="grid sm:grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs font-semibold text-slate-700">Full Name *</label>
                        <input type="text" name="full_name" required class="input-legal !py-1.5">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700">Email Address *</label>
                        <input type="email" name="email" required class="input-legal !py-1.5">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700">WhatsApp Number *</label>
                        <input type="text" name="whatsapp_number" required placeholder="+91 ..." class="input-legal !py-1.5">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700">Preferred Contact *</label>
                        <select name="preferred_contact_method" required class="input-legal !py-1.5">
                            <option value="WhatsApp">WhatsApp</option>
                            <option value="Email">Email</option>
                            <option value="Phone">Phone</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700">Country *</label>
                        <input type="text" name="country" value="India" required class="input-legal !py-1.5">
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="text-xs font-semibold text-slate-700">State *</label>
                            <input type="text" name="state" required class="input-legal !py-1.5">
                        </div>
                        <div>
                            <label class="text-xs font-semibold text-slate-700">City *</label>
                            <input type="text" name="city" required class="input-legal !py-1.5">
                        </div>
                    </div>
                </div>

                <div>
                    <label class="text-xs font-semibold text-slate-700">Brief Details of Requirement *</label>
                    <textarea id="scFormDescription" name="description" rows="3" required class="input-legal"></textarea>
                </div>

                <label class="flex items-start gap-2 text-xs text-slate-600">
                    <input type="checkbox" name="privacy_consent" value="1" required checked class="mt-0.5">
                    <span>I consent to CYM Legal Associates contacting me and agree to the Privacy Policy. *</span>
                </label>

                <button type="submit" class="btn-gold w-full">Submit Enquiry &amp; Send Confirmation</button>
            </form>
        </div>
    </div>
</div>

<script>
function openServiceConsultModal(payload) {
    const parentCat = payload.parentCategory || payload.parent || 'Legal Services';
    const subCat = payload.subCategory || payload.sub || '';
    const serviceName = payload.serviceName || payload.service || subCat || parentCat;
    const summary = payload.summary || ('Connect with CYM Legal Associates for structured guidance on ' + serviceName + '.');
    const waDigits = @json($waDigits);

    const crumb = subCat && serviceName !== subCat
        ? parentCat + '  •  ' + subCat
        : parentCat;

    document.getElementById('scModalBreadcrumb').textContent = crumb;
    document.getElementById('scModalTitle').textContent = serviceName;
    document.getElementById('scModalSummary').textContent = summary;

    const waText = encodeURIComponent(
        'Hello CYM Legal Associates, I need legal assistance regarding ' + parentCat +
        (subCat ? ' - ' + subCat : '') +
        (serviceName && serviceName !== subCat ? ' (' + serviceName + ')' : '') + '.'
    );
    const waHref = 'https://wa.me/' + waDigits + '?text=' + waText;
    document.getElementById('scWhatsappBtn').href = waHref;
    document.getElementById('scModalAltWhatsapp').href = waHref;

    const fullEnquiryUrl = @json(route('enquiry.create')) + '?service=' + encodeURIComponent(parentCat) + '&category=' + encodeURIComponent(serviceName);
    document.getElementById('scFullPageEnquiryLink').href = fullEnquiryUrl;

    document.getElementById('scFormServiceRequired').value = parentCat;
    document.getElementById('scFormEnquiryCategory').value = subCat ? (subCat + (serviceName && serviceName !== subCat ? ' - ' + serviceName : '')) : serviceName;
    document.getElementById('scFormDescription').value = 'Inquiry regarding ' + serviceName + (subCat ? ' (' + subCat + ', ' + parentCat + ')' : '') + ': ';

    showServiceChoiceStep();
    const modal = document.getElementById('serviceConsultModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function showServiceEnquiryStep() {
    document.getElementById('scModalChoiceStep').classList.add('hidden');
    document.getElementById('scModalFormStep').classList.remove('hidden');
}

function showServiceChoiceStep() {
    document.getElementById('scModalFormStep').classList.add('hidden');
    document.getElementById('scModalChoiceStep').classList.remove('hidden');
}

function closeServiceConsultModal() {
    const modal = document.getElementById('serviceConsultModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>
