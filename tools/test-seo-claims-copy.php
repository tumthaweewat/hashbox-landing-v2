<?php
/**
 * Claims batch 3 (2026-12-03): the /services/seo/ title and every guarantee
 * summary must match the terms box on /services/seo/#guarantee.
 *
 * Rules: Google rankings may be collected daily, AI citations follow the
 * contract schedule, clients get periodic reports, and when both criteria are
 * missed 90 days after the technical pass, the next month's fee is waived
 * until the target is met, for up to 3 months.
 */
error_reporting( E_ALL );

function claims_expect( $condition, $message ) {
    if ( ! $condition ) {
        throw new RuntimeException( $message );
    }
}

function claims_len( $s ) {
    return preg_match_all( '/./us', $s );
}

$root  = __DIR__ . '/../';
$fn    = file_get_contents( $root . 'functions.php' );
$terms = file_get_contents( $root . 'page-guarantee-terms.php' );
$seo   = file_get_contents( $root . 'page-seo-service.php' );
$gbp   = file_get_contents( $root . 'docs/gbp/gbp-content-2026-08-30.md' );

// 1. /services/seo/ title in the meta map. The Rank Math row is edited by
//    hand after approval, so no theme code may write it.
$map_start = strpos( $fn, "if ( 'services/seo' === hashbox_current_request_path() ) {" );
claims_expect( false !== $map_start, 'services/seo meta map entry not found' );
preg_match( "/'title'\\s*=>\\s*'([^']+)'/u", substr( $fn, $map_start, strpos( $fn, ');', $map_start ) - $map_start ), $m );
$map_title = isset( $m[1] ) ? $m[1] : '';
claims_expect( '' !== $map_title, 'services/seo map title not found' );
claims_expect( false === strpos( $map_title, 'รายวัน' ), 'services/seo title must not claim daily results' );
claims_expect( 0 === strpos( $map_title, 'รับทำ SEO' ), 'services/seo title must lead with the head term รับทำ SEO' );
claims_expect( claims_len( $map_title ) <= 60, 'services/seo title must be 60 characters or fewer' );
claims_expect( false === strpos( $fn, 'hashbox_sync_seo_service_title_rankmath_meta' ), 'no theme sync may write the services/seo title row' );

// 1b. /services/seo/ H1 (approved 2026-12-03): one H1, the approved words,
//     no first-page promise and no vague "daily data" claim.
claims_expect( 1 === preg_match_all( '/<h1\b/i', $seo ), 'page-seo-service.php must print exactly one H1' );
preg_match( '/<h1 class="hb-hero__title">(.*?)<\/h1>/us', $seo, $h1m );
claims_expect( isset( $h1m[1] ), 'services/seo hero H1 not found' );
$h1_text = trim( preg_replace( '/\s+/u', ' ', strip_tags( str_replace( '<br>', ' ', $h1m[1] ) ) ) );
claims_expect( 'รับทำ SEO สายเทคนิค ติดตามอันดับ Google ทุกวัน' === $h1_text, 'services/seo H1 must read: รับทำ SEO สายเทคนิค ติดตามอันดับ Google ทุกวัน, got: ' . $h1_text );
claims_expect( false === strpos( $h1m[1], 'ติดหน้าแรก' ), 'services/seo H1 must not promise the first page' );
claims_expect( false === strpos( $h1m[1], 'วัดผลด้วยข้อมูลจริงรายวัน' ), 'services/seo H1 must not use the vague daily-data phrase' );

// 1c. Answer-box definition on /services/seo/ (approved 2026-12-03): no
//     first-page promise; the approved sentence leads the <strong>.
preg_match( '/<strong>(บริการรับทำ SEO ของ Hashbox [^<]*)/u', $seo, $defm );
claims_expect( isset( $defm[1] ), 'services/seo answer-box definition not found' );
claims_expect( false === strpos( $defm[1], 'ให้ติดหน้าแรก Google' ), 'services/seo definition must not promise the first page of Google' );
claims_expect( 0 === strpos( $defm[1], 'บริการรับทำ SEO ของ Hashbox ครอบคลุมการปรับโครงสร้างเว็บไซต์ ความเร็ว Schema และเนื้อหา เพื่อให้ Google เข้าใจหน้าเว็บได้ดีขึ้นและเพิ่มโอกาสที่เนื้อหาจะได้รับการอ้างอิงใน AI Search' ), 'services/seo definition must lead with the approved sentence' );
claims_expect( false !== strpos( $defm[1], 'แบบสายขาว ตรวจย้อนได้ทุกขั้นตอน เริ่มต้น ' ), 'services/seo definition must keep the white-hat, audit-trail and price clause' );

// 1d. Timing FAQ and intro (draft 2026-12-03). The visible FAQ and FAQPage
//     JSON-LD both read $faqs, so checking the array covers both.
claims_expect( false === strpos( $seo, 'ทำ SEO ให้ติดหน้าแรก Google ใช้เวลากี่เดือน?' ), 'timing FAQ must not ask about reaching the first page' );
claims_expect( false !== strpos( $seo, "'q' => 'เริ่มเห็นอันดับ Google เปลี่ยนแปลงได้เมื่อไร และขึ้นอยู่กับอะไรบ้าง?'" ), 'timing FAQ question must use the QA wording' );
preg_match( "/'q' => 'เริ่มเห็นอันดับ Google[^']*', 'a' => '([^']+)'/u", $seo, $tfaq );
claims_expect( isset( $tfaq[1] ), 'timing FAQ answer not found' );
claims_expect( 'อันดับอาจเริ่มขยับต่างเวลากัน ขึ้นอยู่กับสภาพเว็บ เนื้อหา และการแข่งขันของคำค้น ทีมติดตามอันดับ Google ทุกวัน และใช้ข้อมูลจาก Search Console ดูจำนวนครั้งที่เว็บแสดงผลกับจำนวนคำค้นใน 20 อันดับแรก ส่วนรอบประเมินตามการันตีอธิบายไว้ในข้อถัดไป' === $tfaq[1], 'timing FAQ answer must match the approved short answer exactly' );
// The guarantee numbers live in the next FAQ, which the short answer points to.
preg_match_all( "/array\( 'q' => '([^']+)', 'a' => '([^']+)' \)/u", $seo, $all_faqs, PREG_SET_ORDER );
foreach ( $all_faqs as $k => $row ) {
    if ( 0 === strpos( $row[1], 'เริ่มเห็นอันดับ Google' ) ) {
        $timing_index = $k;
    }
}
claims_expect( isset( $timing_index, $all_faqs[ $timing_index + 1 ] ), 'a FAQ must follow the timing FAQ' );
$next_faq = $all_faqs[ $timing_index + 1 ];
claims_expect( 0 === strpos( $next_faq[1], 'การันตี "ไม่โต ไม่จ่าย"' ), 'the FAQ after the timing FAQ must be the guarantee FAQ' );
foreach ( array( 'งานเทคนิคผ่านใน 30 วัน', 'หลังจากนั้นนับ 90 วัน', 'ไม่เพิ่ม 50%', 'คำใน Top-20 ไม่เพิ่ม 5 คำ', 'ยกเว้นค่าบริการเดือนถัดไปจนถึงเป้า สูงสุด 3 เดือน' ) as $need ) {
    claims_expect( false !== strpos( $next_faq[2], $need ), 'guarantee FAQ must state the approved timeline: ' . $need );
}
preg_match( '/<p class="hb-hero__sub">([^<]+)<\/p>/u', $seo, $intro );
claims_expect( isset( $intro[1] ), 'services/seo intro paragraph not found' );
claims_expect( 0 !== strpos( $intro[1], 'บริการรับทำ SEO ของ Hashbox' ), 'intro must not open with the same words as the definition box' );
claims_expect( false === strpos( $intro[1], 'ไม่ได้แค่ติดอันดับ' ), 'intro must not imply a ranking outcome' );
claims_expect( 1 === substr_count( $seo, '>บริการรับทำ SEO ของ Hashbox' ), 'only the definition box may open a block with บริการรับทำ SEO ของ Hashbox' );

// 1e. Third result stat (approved 2026-12-03): the unsourced time-to-rank
//     claim is gone and the Rank Project figure reads exactly as approved.
claims_expect( false === strpos( $seo, 'Time-to-rank' ), 'services/seo must not show the unsourced Time-to-rank stat' );
claims_expect( false === strpos( $seo, 'ลดจาก ~6 เดือน' ), 'services/seo must not show the unsourced ~6 months caption' );
$stat3 = '<span class="hb-stat__value">20+<span class="hb-stat__unit">คำค้น</span></span>' . "\n"
    . '                <p class="hb-stat__label">คำค้นที่ไม่รวมชื่อแบรนด์ อยู่บนหน้าแรก Google ใน 90 วันแรก</p>' . "\n"
    . '                <p class="hb-stat__caption"><a href="<?php echo esc_url( home_url( \'/work/rank-project/#proof\' ) ); ?>">เคส Rank Project</a></p>';
claims_expect( 1 === substr_count( $seo, $stat3 ), 'third result stat must match the approved wording and case link exactly' );
preg_match( '/<p class="hb-stat__label">คำค้นที่ไม่รวมชื่อแบรนด์[^<]*<\/p>/u', $seo, $stat3_label );
claims_expect( isset( $stat3_label[0] ) && false === strpos( $stat3_label[0], 'ขึ้นหน้าแรก' ) && false === strpos( $stat3_label[0], 'ติดหน้าแรก' ), 'third stat label must say อยู่ only, not ขึ้น/ติดหน้าแรก' );

// 2. Wording that must not come back.
$retired = array(
    'functions.php'            => array( $fn, array( 'ไม่ถึงทำต่อฟรี', 'Top-20 +5 คำใน 90 วัน' ) ),
    'page-guarantee-terms.php' => array( $terms, array( 'ไม่ถึงทำต่อฟรี', 'Top-20 +5 คำใน 90 วัน', 'เราจึงทำเดือนถัดไปให้ฟรี', '<strong>ไม่ถึง:</strong> เดือนถัดไปฟรี', '+5 คำ ใน 90 วัน นับยังไง' ) ),
    'page-seo-service.php'     => array( $seo, array( 'เราทำต่อให้ฟรีเดือนต่อเดือน', 'เราทำเดือนต่อไปให้ฟรี' ) ),
    'gbp-content-2026-08-30.md' => array( $gbp, array( 'ไม่ถึง เดือนถัดไปฟรี', 'หน้าสำคัญอยู่ใน index' ) ),
);
foreach ( $retired as $file => $pair ) {
    foreach ( $pair[1] as $old ) {
        claims_expect( false === strpos( $pair[0], $old ), $file . ' still has: ' . $old );
    }
}

// 3. The fee-waiver wording is in every place that summarises the guarantee.
$waiver = 'ยกเว้นค่าบริการเดือนถัดไปจนถึงเป้า สูงสุด 3 เดือน';
claims_expect( 2 === substr_count( $fn, 'พลาดทั้งสองเกณฑ์ ' . $waiver ), 'functions.php: terms meta + llms line must use the fee-waiver wording' );
claims_expect( false !== strpos( $fn, 'ครบ 90 วันหลังผ่าน' ), 'functions.php: the 90 days must start after the technical pass' );
claims_expect( 3 <= substr_count( $seo, $waiver ), 'page-seo-service.php: FAQ, tier-2 cell and the terms box must share the fee-waiver wording' );
claims_expect( false !== strpos( $terms, 'พลาดทั้งสองเกณฑ์ ' . $waiver ), 'guarantee-terms $desc must use the fee-waiver wording' );
claims_expect( false !== strpos( $terms, '<strong>พลาดทั้งสองเกณฑ์:</strong> ยกเว้นค่าบริการเดือนถัดไป' ), 'guarantee-terms summary box must use the fee-waiver wording' );
claims_expect( false !== strpos( $terms, 'เมื่อพลาดทั้งสองเกณฑ์ เราจึงยกเว้นค่าบริการเดือนถัดไป' ), 'guarantee-terms FAQ must use the fee-waiver wording' );
claims_expect( false !== strpos( $gbp, 'ถ้าพลาดทั้งสองเกณฑ์ ' . $waiver ), 'GBP post #1 must use the fee-waiver wording' );
claims_expect( false !== strpos( $gbp, 'หน้าเงินในขอบเขต index ครบ) ไม่ผ่าน เราแก้ฟรี' ), 'GBP post #1 must scope the index check to money pages' );

// 4. The FAQ uses the same case-by-case KPI band and window as the terms box.
claims_expect( false === strpos( $seo, 'baseline เกิน 100,000 impressions/เดือน' ), 'page-seo-service.php FAQ still uses the old 100,000/month band' );
claims_expect( 2 === substr_count( $seo, 'baseline ต่ำกว่า 200 หรือเกิน 100,000 impressions/28 วัน ตกลง KPI รายเคส' ), 'FAQ and terms box on /services/seo/ must share the 200–100,000 per 28 days band' );
claims_expect( false !== strpos( $terms, '<strong>ชั้นที่ 2 (90 วันหลังชั้น 1 ผ่าน):</strong>' ), 'guarantee-terms summary must say the 90 days start after tier 1 passes' );
claims_expect( false !== strpos( $terms, '<section class="hb-section" id="tier2">' ) && false !== strpos( $terms, 'เมื่อครบ 90 วันหลังชั้นที่ 1 ผ่าน นับยังไง</h2>' ), 'tier-2 heading must say ผ่าน and keep id tier2' );

// 5. Terms-page meta description fits the 155-character limit.
preg_match( "/'guarantee-terms' => array\\(\\s*'title'\\s*=>\\s*'[^']+',\\s*'description' => '([^']+)'/u", $fn, $gt );
claims_expect( isset( $gt[1] ), 'guarantee-terms meta description not found' );
claims_expect( claims_len( $gt[1] ) <= 155, 'guarantee-terms meta description must be 155 characters or fewer, got ' . claims_len( $gt[1] ) );

echo "Claims copy: /services/seo/ title has no daily-results claim and no theme sync; H1, answer-box definition, timing FAQ, intro and third stat use approved or QA wording; guarantee summaries, FAQ and GBP post #1 use the fee-waiver terms; terms meta within 155.\n";
