<?php
/**
 * የፖሊ ግቢ ጉባኤ አስተዳደር ሥርዓት - አጋዥ ተግባራት (Helper Functions)
 * PolyCampus Gibi Gubaye - General Helper Functions
 *
 * ይህ ፋይል የሁኔታ ማሳያዎችን፣ ጽሑፍ ማሳጠሪያዎችን፣ የኮርስና የቤተሰብ መረጃ
 * መፈለጊያዎችን እና ሌሎች አጋዥ የሆኑ ተግባራትን ይዟል።
 */

require_once __DIR__ . '/config.php';

// ----------------------------------------------------------------------------
// 1. የሁኔታ (Status) አጋዥ ተግባራት
// ----------------------------------------------------------------------------

/**
 * የኮርስ ወይም የምዝገባ ሁኔታን የአማርኛ ስያሜ ይመልሳል
 *
 * @param string $status የሁኔታ ኮድ ('open', 'soon', 'ongoing', 'closed')
 * @return string የአማርኛ መጠሪያ
 */
function getStatusLabel(string $status): string {
    return STATUS_LABELS[$status] ?? 'ያልታወቀ';
}

/**
 * የሁኔታውን የቀለም ኮድ (Hex Color) ይመልሳል
 *
 * @param string $status የሁኔታ ኮድ
 * @return string የቀለም ኮድ (ምሳሌ፦ #2e7d32)
 */
function getStatusColor(string $status): string {
    return STATUS_COLORS[$status] ?? '#1a237e';
}

/**
 * ለሁኔታ ባጅ (Badge) የሚሆኑ የ Tailwind CSS ክላሶችን ይመልሳል
 * በ ui.tsx ውስጥ ካለው STATUS_STYLE እና STATUS_SOFT ጋር ተመሳሳይ ነው
 *
 * @param string $status የሁኔታ ኮድ ('open', 'soon', 'ongoing', 'closed')
 * @param bool $soft የደመቀ ወይስ የለሰለሰ የጀርባ ቀለም እንዲሆን
 * @return string የ CSS ክላሶች
 */
function getStatusBadgeClass(string $status, bool $soft = false): string {
    if ($soft) {
        switch ($status) {
            case STATUS_OPEN:
                return 'bg-st-open/10 text-st-open ring-1 ring-inset ring-st-open/20';
            case STATUS_SOON:
                return 'bg-st-soon/15 text-[#8a5a00] ring-1 ring-inset ring-st-soon/30';
            case STATUS_ONGOING:
                return 'bg-st-ongoing/10 text-st-ongoing ring-1 ring-inset ring-st-ongoing/20';
            case STATUS_CLOSED:
                return 'bg-st-closed/10 text-st-closed ring-1 ring-inset ring-st-closed/20';
            default:
                return 'bg-neutral-100 text-neutral-700 ring-1 ring-inset ring-neutral-200';
        }
    } else {
        switch ($status) {
            case STATUS_OPEN:
                return 'bg-st-open text-white shadow-sm';
            case STATUS_SOON:
                return 'bg-st-soon text-ink shadow-sm';
            case STATUS_ONGOING:
                return 'bg-st-ongoing text-white shadow-sm';
            case STATUS_CLOSED:
                return 'bg-st-closed text-white shadow-sm';
            default:
                return 'bg-neutral-600 text-white shadow-sm';
        }
    }
}

/**
 * የሁኔታ ባጅን ሙሉ የ HTML ኮድ ያመነጫል (Render Status Badge HTML)
 *
 * @param string $status የሁኔታ ኮድ
 * @param bool $soft የለሰለሰ ቀለም መልክ እንዲኖረው
 * @param string $extraClass ተጨማሪ ክላስ
 * @return string HTML
 */
function renderStatusBadge(string $status, bool $soft = false, string $extraClass = ''): string {
    $label = getStatusLabel($status);
    $badgeClasses = getStatusBadgeClass($status, $soft);

    $dotClass = $soft
        ? 'bg-current'
        : ($status === STATUS_SOON ? 'bg-ink/70' : 'bg-white/90');

    $pulse = ($status === STATUS_ONGOING || $status === STATUS_OPEN) ? 'animate-pulse' : '';

    return sprintf(
        '<span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-semibold %s %s">
            <span class="size-1.5 rounded-full %s %s"></span>
            %s
        </span>',
        htmlspecialchars($badgeClasses, ENT_QUOTES, 'UTF-8'),
        htmlspecialchars($extraClass, ENT_QUOTES, 'UTF-8'),
        htmlspecialchars($dotClass, ENT_QUOTES, 'UTF-8'),
        $pulse,
        htmlspecialchars($label, ENT_QUOTES, 'UTF-8')
    );
}

// ----------------------------------------------------------------------------
// 2. የጽሑፍ አጋዥ ተግባራት (Text Utilities)
// ----------------------------------------------------------------------------

/**
 * ጽሑፍን ከተሰጠው ርዝመት በላይ ሲሆን አሳጥሮ "..." ያክላል (Multi-byte UTF-8 Safe)
 * የአማርኛ ፊደላት እንዳይቆራረጡ mb_* ተግባራትን ይጠቀማል
 *
 * @param string|null $text የሚቆረጠው ጽሑፍ
 * @param int $length የሚፈለገው የቁምፊ ብዛት
 * @param string $append መጨረሻ ላይ የሚጨመር ምልክት
 * @return string ያጠረው ጽሑፍ
 */
function truncateText(?string $text, int $length = 100, string $append = '...'): string {
    if (empty($text)) {
        return '';
    }
    if (mb_strlen($text, 'UTF-8') <= $length) {
        return $text;
    }
    return mb_substr($text, 0, $length, 'UTF-8') . $append;
}

/**
 * የገባን ጽሑፍ ከደህንነት ስጋት ያጸዳል (Sanitize text for HTML output)
 *
 * @param string|null $data
 * @return string
 */
function sanitize(?string $data): string {
    return htmlspecialchars(trim($data ?? ''), ENT_QUOTES, 'UTF-8');
}

// ----------------------------------------------------------------------------
// 3. የኮርስና የቤተሰብ መረጃ መፈለጊያ ተግባራት (Data Finders)
// ----------------------------------------------------------------------------

/**
 * ኮርስን በመለያ ቁጥሩ (ID) ፈልጎ ይመልሳል
 *
 * @param array $courses የኮርሶች ዝርዝር
 * @param string $id የሚፈለገው ኮርስ መለያ
 * @return array|null የተገኘው ኮርስ መረጃ ወይም ካልተገኘ null
 */
function getCourseById(array $courses, string $id): ?array {
    foreach ($courses as $course) {
        if (isset($course['id']) && (string)$course['id'] === (string)$id) {
            return $course;
        }
    }
    return null;
}

/**
 * አበውን (Ancestor) በመለያ ቁጥሩ ፈልጎ ይመልሳል
 *
 * @param array $ancestors የአበው ዝርዝር
 * @param string $id የሚፈለገው አበው መለያ
 * @return array|null የተገኘው አበው ወይም null
 */
function getAncestorById(array $ancestors, string $id): ?array {
    foreach ($ancestors as $ancestor) {
        if (isset($ancestor['id']) && (string)$ancestor['id'] === (string)$id) {
            return $ancestor;
        }
    }
    return null;
}

/**
 * በአንድ አበው ሥር ያሉትን ሁሉንም ቤተሰቦች ይመድባል
 *
 * @param array $families የቤተሰቦች ዝርዝር
 * @param string $ancestorId የአበው መለያ ቁጥር
 * @return array በዚያ አበው ሥር የተገኙ ቤተሰቦች ዝርዝር
 */
function getFamiliesByAncestor(array $families, string $ancestorId): array {
    $result = [];
    foreach ($families as $family) {
        if (isset($family['ancestorId']) && (string)$family['ancestorId'] === (string)$ancestorId) {
            $result[] = $family;
        }
    }
    return $result;
}

/**
 * ቤተሰብን በመለያ ቁጥሩ (ID) ፈልጎ ይመልሳል
 *
 * @param array $families የቤተሰቦች ዝርዝር
 * @param string $id የሚፈለገው ቤተሰብ መለያ
 * @return array|null የተገኘው ቤተሰብ ወይም null
 */
function getFamilyById(array $families, string $id): ?array {
    foreach ($families as $family) {
        if (isset($family['id']) && (string)$family['id'] === (string)$id) {
            return $family;
        }
    }
    return null;
}

// ----------------------------------------------------------------------------
// 4. የኢትዮጵያ ኦርቶዶክስ መስቀልና ዓርማ አመንጪዎች (SVG Renderers)
// ----------------------------------------------------------------------------

/**
 * የኢትዮጵያ ኦርቶዶክስ ተዋሕዶ መስቀል ምልክት (CrossMark SVG)
 *
 * @param string $className የ SVG መጠኑና ክላስ
 * @param float $strokeWidth የስክሪፕቱ ውፍረት
 * @return string SVG HTML
 */
function renderEthiopicCross(string $className = 'size-5', float $strokeWidth = 1.6): string {
    return '
    <svg viewBox="0 0 48 48" class="' . htmlspecialchars($className, ENT_QUOTES, 'UTF-8') . '" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <g transform="rotate(0 24 24)"><path d="M24 17V10.5"/><circle cx="24" cy="7" r="2.6"/><circle cx="20.2" cy="10" r="1.9"/><circle cx="27.8" cy="10" r="1.9"/></g>
        <g transform="rotate(90 24 24)"><path d="M24 17V10.5"/><circle cx="24" cy="7" r="2.6"/><circle cx="20.2" cy="10" r="1.9"/><circle cx="27.8" cy="10" r="1.9"/></g>
        <g transform="rotate(180 24 24)"><path d="M24 17V10.5"/><circle cx="24" cy="7" r="2.6"/><circle cx="20.2" cy="10" r="1.9"/><circle cx="27.8" cy="10" r="1.9"/></g>
        <g transform="rotate(270 24 24)"><path d="M24 17V10.5"/><circle cx="24" cy="7" r="2.6"/><circle cx="20.2" cy="10" r="1.9"/><circle cx="27.8" cy="10" r="1.9"/></g>
        <g transform="rotate(45 24 24)"><path d="M24 16.5v-3"/><circle cx="24" cy="11.6" r="1.1"/></g>
        <g transform="rotate(135 24 24)"><path d="M24 16.5v-3"/><circle cx="24" cy="11.6" r="1.1"/></g>
        <g transform="rotate(225 24 24)"><path d="M24 16.5v-3"/><circle cx="24" cy="11.6" r="1.1"/></g>
        <g transform="rotate(315 24 24)"><path d="M24 16.5v-3"/><circle cx="24" cy="11.6" r="1.1"/></g>
        <path d="M24 16.5 31.5 24 24 31.5 16.5 24Z"/>
        <circle cx="24" cy="24" r="2.2"/>
    </svg>';
}

/**
 * የግቢ ጉባኤውን ዋና አርማ ምልክት (LogoMark SVG) ያመነጫል
 *
 * @param string $className የ SVG መጠኑና ክላስ
 * @return string SVG HTML
 */
function renderLogoMark(string $className = 'size-10'): string {
    return '
    <svg viewBox="0 0 48 48" class="' . htmlspecialchars($className, ENT_QUOTES, 'UTF-8') . '" aria-hidden="true">
        <rect width="48" height="48" rx="12" fill="#1A237E"/>
        <rect x="2.5" y="2.5" width="43" height="43" rx="10" fill="none" stroke="#C9A227" stroke-opacity=".35"/>
        <g transform="translate(24 18.5) scale(.56) translate(-24 -24)" fill="none" stroke="#E2BE4A" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
            <g transform="rotate(0 24 24)"><path d="M24 17V10.5"/><circle cx="24" cy="7" r="2.6"/><circle cx="20.2" cy="10" r="1.9"/><circle cx="27.8" cy="10" r="1.9"/></g>
            <g transform="rotate(90 24 24)"><path d="M24 17V10.5"/><circle cx="24" cy="7" r="2.6"/><circle cx="20.2" cy="10" r="1.9"/><circle cx="27.8" cy="10" r="1.9"/></g>
            <g transform="rotate(180 24 24)"><path d="M24 17V10.5"/><circle cx="24" cy="7" r="2.6"/><circle cx="20.2" cy="10" r="1.9"/><circle cx="27.8" cy="10" r="1.9"/></g>
            <g transform="rotate(270 24 24)"><path d="M24 17V10.5"/><circle cx="24" cy="7" r="2.6"/><circle cx="20.2" cy="10" r="1.9"/><circle cx="27.8" cy="10" r="1.9"/></g>
            <path d="M24 16.5 31.5 24 24 31.5 16.5 24Z"/>
            <circle cx="24" cy="24" r="2.2"/>
        </g>
        <path d="M9 33.5c5-2.4 10-2.4 15 .6 5-3 10-3 15-.6V40c-5-2.4-10-2.4-15 .6-5-3-10-3-15-.6Z" fill="#C9A227"/>
        <path d="M24 34.1v6.5" stroke="#1A237E" stroke-width="1.2"/>
    </svg>';
}
