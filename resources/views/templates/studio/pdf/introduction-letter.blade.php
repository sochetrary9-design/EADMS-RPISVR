@php
    use App\Services\DocumentStudio\IntroductionLetterBuilder;

    $renderRichHtml = static function (?string $text, bool $autoBoldQuotes, bool $preserveLineBreaks = false): string {
        $raw = (string) ($text ?? '');
        if (trim($raw) === '') {
            return '';
        }

        $lines = $preserveLineBreaks
            ? (preg_split('/\r\n|\r|\n/', $raw) ?: [$raw])
            : [$raw];

        $renderedLines = [];
        foreach ($lines as $line) {
            $segments = IntroductionLetterBuilder::parseInlineBoldSegments($line, $autoBoldQuotes);
            $html = '';
            foreach ($segments as $seg) {
                $escaped = e($seg['text']);
                $html .= $seg['bold'] ? '<b>' . $escaped . '</b>' : $escaped;
            }
            $renderedLines[] = $html;
        }

        return implode('<br>', $renderedLines);
    };

    $autoBoldQuotes = (bool) ($data['auto_bold_quotes'] ?? true);
    $layoutMode     = in_array(($data['layout_mode'] ?? 'inline'), ['roster', 'attached_roster'], true) ? 'roster' : 'inline';
    $staffList      = array_values(array_filter($data['staff'] ?? [], fn ($s) => trim((string) ($s['name'] ?? '')) !== ''));

    $letterNoRaw     = trim((string) ($data['letter_no'] ?? ''));
    $letterNoDisplay = $letterNoRaw !== ''
        ? IntroductionLetterBuilder::toKhmerNumerals($letterNoRaw)
        : '.........................';

    $reference = trim((string) ($data['reference'] ?? ''));
    $mission   = trim((string) ($data['mission'] ?? ''));

    $leadPhrase = $layoutMode === 'roster'
        ? 'មន្ត្រីរាជការ នៃវិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង ដែលមានរាយនាមដូចក្នុងបញ្ជីភ្ជាប់មកជាមួយនេះត្រូវបានចាត់តាំងដើម្បី'
        : 'មន្ត្រីរាជការ នៃវិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង ដែលមាននាមដូចខាងក្រោមត្រូវបានចាត់តាំងដើម្បី';

    $missionSpacer = ($mission !== '' && (str_starts_with($mission, '“') || str_starts_with($mission, '"') || str_starts_with($mission, '**')))
        ? ' '
        : '';

    $missionHtml = $mission !== ''
        ? e($leadPhrase . $missionSpacer) . $renderRichHtml($mission, $autoBoldQuotes, false)
        : e($leadPhrase . 'ចុះបំពេញបេសកកម្ម។');

    $departureDate = trim((string) ($data['departure_date'] ?? '')) ?: '...........................';
    $returnDate    = trim((string) ($data['return_date'] ?? '')) ?: '...........................';
    $transport     = trim((string) ($data['transport'] ?? '')) ?: 'រថយន្ត។';
    $remarks       = trim((string) ($data['remarks'] ?? ''));
    $dressCode     = trim((string) ($data['dress_code'] ?? ''));
    $lunarDate     = trim((string) ($data['lunar_date'] ?? ''));
    $solarDate     = trim((string) ($data['solar_date'] ?? ''));
    $signatory     = trim((string) ($data['signatory'] ?? '')) ?: 'នាយកវិទ្យាស្ថាន';
@endphp
<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: khmersiemreap;
            font-size: 12pt;
            line-height: 1.65;
            color: #0F172A;
            margin: 0;
            padding: 0;
        }
        .muol {
            font-family: khmermuol;
            font-weight: normal;
        }
        .siemreap {
            font-family: khmersiemreap;
        }
        table {
            border-collapse: collapse;
        }
        .borderless td {
            border: none;
            vertical-align: top;
            padding: 2pt 0;
            line-height: 1.65;
        }
        .body-paragraph {
            text-align: left;
            text-indent: 20mm;
            line-height: 1.65;
            margin: 4pt 0 6pt 0;
        }
        .roster-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        .roster-table th,
        .roster-table td {
            border: 0.6pt solid #334155;
            padding: 4pt 6pt;
            font-size: 11pt;
            line-height: 1.55;
            vertical-align: middle;
        }
        .roster-table th {
            background-color: #F1F5F9;
            font-weight: bold;
            text-align: center;
        }
        .roster-table tr {
            page-break-inside: avoid;
        }
    </style>
</head>
<body>

    {{-- 1. Top Motto Header + Inline SVG Khmer Ornament --}}
    <table width="100%" class="borderless">
        <tr>
            <td align="center" style="font-family: khmermuol; font-size: 12pt; font-weight: normal; line-height: 1.65; padding: 0 0 2px 0;">
                ព្រះរាជាណាចក្រកម្ពុជា
            </td>
        </tr>
        <tr>
            <td align="center" style="font-family: khmersiemreap; font-size: 12pt; line-height: 1.6; padding: 0 0 2px 0;">
                ជាតិ សាសនា ព្រះមហាក្សត្រ
            </td>
        </tr>
        <tr>
            <td align="center" style="padding: 2px 0 8px 0;">
                <img src="{{ public_path('images/tacteing-3.svg') }}"
                     alt=""
                     style="width: 24mm; height: auto;">
            </td>
        </tr>
    </table>

    {{-- 2. Ministry, Institute & Letter Number (Airy line-height 1.75) --}}
    <table width="100%" class="borderless" style="margin-bottom: 10px;">
        <tr>
            <td class="muol" style="font-size: 11pt; line-height: 1.75; padding: 0 0 2px 0;">
                ក្រសួងការងារ និងបណ្តុះបណ្តាលវិជ្ជាជីវៈ
            </td>
        </tr>
        <tr>
            <td class="muol" style="font-size: 11pt; line-height: 1.75; padding: 0 0 2px 0;">
                វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង
            </td>
        </tr>
        <tr>
            <td class="muol" style="font-size: 11pt; line-height: 1.75; padding: 2px 0 0 0;">
                លេខ ៖ {{ $letterNoDisplay }} វ.ព.ភ.ត.ស.ស្វរ/ឧ.ទ.ន
            </td>
        </tr>
    </table>

    {{-- 3. Centered Document Title --}}
    <div align="center" class="muol" style="font-size: 12pt; line-height: 1.65; margin: 4px 0 12px 0;">
        លិខិតឧទ្ទេសនាម
    </div>

    {{-- 4. Reference (យោង ៖ — text starts cleanly at 20mm) --}}
    @if($reference !== '')
        <table width="100%" class="borderless" style="margin-bottom: 8px;">
            <tr>
                <td width="12mm" style="white-space: nowrap;">
                    <span class="muol" style="font-size: 11pt; text-decoration: underline;">យោង</span>
                </td>
                <td width="8mm" align="center"><b>៖</b></td>
                <td style="text-align: left; font-size: 12pt; line-height: 1.65;">{!! $renderRichHtml($reference, $autoBoldQuotes, true) !!}</td>
            </tr>
        </table>
    @endif

    {{-- 5. Mission Paragraph --}}
    <p class="body-paragraph">{!! $missionHtml !!}</p>

    {{-- 6. Inline Staff List (22mm + 50mm = 72mm colon offset, 8mm gap after colon) --}}
    @if($layoutMode === 'inline' && count($staffList) > 0)
        <table width="100%" class="borderless" style="margin-top: 8px; margin-bottom: 0;">
            @foreach($staffList as $idx => $person)
                @php
                    $num   = IntroductionLetterBuilder::toKhmerNumerals($idx + 1);
                    $parts = IntroductionLetterBuilder::splitStaffNameParts($person);
                    $pos   = trim((string) ($person['position'] ?? ''));
                    $dept  = trim((string) ($person['department'] ?? ''));
                    $roleText = $pos !== '' ? $pos : ($dept !== '' ? $dept : '—');
                @endphp
                <tr>
                    <td width="22mm"></td>
                    <td width="50mm" style="line-height: 1.65;">
                        <span class="siemreap">{{ $num }}. {{ $parts['honorific'] !== '' ? $parts['honorific'] . ' ' : '' }}</span><span class="muol" style="font-size: 11pt;">{{ $parts['name'] }}</span>
                    </td>
                    <td width="6mm"></td>
                    <td style="line-height: 1.65; padding-left: 8mm;">{{ $roleText }}</td>
                </tr>
            @endforeach
        </table>

        {{-- Clear Vertical Separation Between Staff List and Travel Details --}}
        <div style="height: 10px; line-height: 10px; font-size: 1px;">&nbsp;</div>
    @endif

    {{-- 7. Travel Details (17mm + 55mm = 72mm colon offset, 8mm gap after colon) --}}
    <table width="100%" class="borderless" style="margin-top: {{ ($layoutMode === 'roster' || count($staffList) === 0) ? '8px' : '0' }}; margin-bottom: 0;">
        <tr>
            <td width="17mm"></td>
            <td width="55mm" style="line-height: 1.65;">– កាលបរិច្ឆេទចេញដំណើរ</td>
            <td width="6mm" align="center"><b>៖</b></td>
            <td style="line-height: 1.65; padding-left: 8mm;">{{ $departureDate }}</td>
        </tr>
        <tr>
            <td width="17mm"></td>
            <td width="55mm" style="line-height: 1.65;">– កាលបរិច្ឆេទត្រឡប់មកវិញ</td>
            <td width="6mm" align="center"><b>៖</b></td>
            <td style="line-height: 1.65; padding-left: 8mm;">{{ $returnDate }}</td>
        </tr>
        <tr>
            <td width="17mm"></td>
            <td width="55mm" style="line-height: 1.65;">– មធ្យោបាយធ្វើដំណើរ</td>
            <td width="6mm" align="center"><b>៖</b></td>
            <td style="line-height: 1.65; padding-left: 8mm;">{{ $transport }}</td>
        </tr>
    </table>

    {{-- 8. Closing Sentence (with clear top & bottom spacing) --}}
    <p class="body-paragraph" style="margin-top: 10px; margin-bottom: 10px;">
        សំណូមពរដល់អាជ្ញាធរមានសមត្ថកិច្ចគ្រប់លំដាប់ថ្នាក់មេត្តាជួយសម្រួលបេសកកម្មនេះឱ្យទទួលបានជោគជ័យ។
    </p>

    {{-- 9. Optional Remarks & Dress Code (Flush Left, Bold, 30mm label col) --}}
    @if($remarks !== '' || $dressCode !== '')
        <table width="100%" class="borderless" style="margin-top: 2px; margin-bottom: 4px; font-weight: bold;">
            @if($remarks !== '')
                <tr>
                    <td width="30mm" style="line-height: 1.65;"><b>បញ្ជាក់</b></td>
                    <td width="6mm" align="center"><b>៖</b></td>
                    <td style="line-height: 1.65;"><b>{{ $remarks }}</b></td>
                </tr>
            @endif
            @if($dressCode !== '')
                <tr>
                    <td width="30mm" style="line-height: 1.65;"><b>សម្លៀកបំពាក់</b></td>
                    <td width="6mm" align="center"><b>៖</b></td>
                    <td style="line-height: 1.65;"><b>{{ $dressCode }}</b></td>
                </tr>
            @endif
        </table>
    @endif

    {{-- 10. Signature Block (36% spacer + 64% block, nowrap lunar date) --}}
    <div style="page-break-inside: avoid; margin-top: 14px;">
        <table width="100%" class="borderless">
            <tr>
                <td width="36%"></td>
                <td width="64%" align="center" style="text-align: center;">
                    @if($lunarDate !== '')
                        <div style="font-size: 12pt; line-height: 1.55; white-space: nowrap; margin-bottom: 2px;">{{ $lunarDate }}</div>
                    @endif
                    @if($solarDate !== '')
                        <div style="font-size: 12pt; line-height: 1.55; margin-bottom: 2px;">{{ $solarDate }}</div>
                    @endif
                    <div class="muol" style="font-size: 11pt; line-height: 1.55; padding-top: 4px;">{{ $signatory }}</div>
                </td>
            </tr>
        </table>
    </div>

    {{-- 11. Page 2: Attached Roster Table (Roster Mode) --}}
    @if($layoutMode === 'roster' && count($staffList) > 0)
        <pagebreak />

        <div align="center" class="muol" style="font-size: 12pt; line-height: 1.65; margin-bottom: 6px;">
            បញ្ជីរាយនាមមន្ត្រីរាជការ និងគ្រូបច្ចេកទេស
        </div>
        @if($mission !== '')
            <div align="center" style="font-size: 11pt; line-height: 1.65; color: #334155; margin-bottom: 10px;">
                {!! $renderRichHtml($mission, $autoBoldQuotes, false) !!}
            </div>
        @endif

        <table class="roster-table">
            <thead>
                <tr>
                    <th width="12mm">ល.រ</th>
                    <th width="48mm">គោត្តនាម និងនាម</th>
                    <th width="18mm">ភេទ</th>
                    <th width="46mm">តួនាទី</th>
                    <th width="52mm">ការិយាល័យ/ដេប៉ាតឺម៉ង់</th>
                </tr>
            </thead>
            <tbody>
                @foreach($staffList as $idx => $person)
                    <tr>
                        <td align="center">{{ IntroductionLetterBuilder::toKhmerNumerals($idx + 1) }}</td>
                        <td>{{ IntroductionLetterBuilder::formatPersonName($person) }}</td>
                        <td align="center">{{ trim((string) ($person['gender'] ?? '')) ?: '—' }}</td>
                        <td>{{ trim((string) ($person['position'] ?? '')) ?: '—' }}</td>
                        <td>{{ trim((string) ($person['department'] ?? '')) ?: '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

</body>
</html>
