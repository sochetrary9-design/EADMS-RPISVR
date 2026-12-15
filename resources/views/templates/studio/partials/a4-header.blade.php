{{-- 1. Top-Center National Motto + Tacteing Ornament --}}
<div class="text-center mb-2">
    <div class="studio-font-muol" style="font-size: 13pt; line-height: 1.45;">ព្រះរាជាណាចក្រកម្ពុជា</div>
    <div class="studio-font-siemreap font-normal" style="font-size: 13pt; line-height: 1.4;">ជាតិ សាសនា ព្រះមហាក្សត្រ</div>
    <div class="flex justify-center mt-0.5 mb-1">
        <img src="{{ asset('images/tacteing-3.svg') }}"
             alt=""
             style="width: 22mm; height: auto;"
             class="select-none pointer-events-none">
    </div>
</div>

{{-- 2. Left-Aligned RPITSSVR Logo (Height 3cm x Width 2.9cm) + Ministry & Institute + Document No --}}
<div class="mb-4 text-left flex flex-col items-start">
    <img src="{{ asset('images/logo.png') }}"
         alt="RPITSSVR Logo"
         style="width: 2.9cm; height: 3cm;"
         class="object-contain mb-1.5 select-none pointer-events-none">
    <div class="studio-font-muol text-left sm:whitespace-nowrap" style="font-size: 12pt; line-height: 1.35;">
        ក្រសួងការងារ និងបណ្តុះបណ្តាលវិជ្ជាជីវៈ
    </div>
    <div class="studio-font-muol text-left sm:whitespace-nowrap" style="font-size: 12pt; line-height: 1.35;">
        វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង
    </div>
    <div class="studio-font-muol text-left mt-0.5" style="font-size: 12pt; line-height: 1.35;">
        <span>លេខៈ </span>
        <span x-text="(form.letter_no || '').trim() ? window.eadmsStudioUtils.toKhmerNum(form.letter_no.trim()) : '.................'"></span>
        <span x-show="(form.letter_code || '').trim() !== ''" x-text="' ' + (form.letter_code || '').trim()"></span>
    </div>
</div>
