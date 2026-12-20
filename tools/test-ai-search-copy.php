<?php
/**
 * /services/ai-search/ refresh (2026-12-21).
 *
 * Keyword "รับทำ AI Search" stays on the owner page: the answer box opens with it,
 * measurement and proof precede the report example,
 * FAQ and FAQPage schema read one array, the contact route is untouched, and no
 * unapproved number appears in the new copy.
 */
error_reporting( E_ALL );

function ais_expect( $condition, $message ) {
    if ( ! $condition ) {
        throw new RuntimeException( $message );
    }
}
function ais_len( $s ) {
    return preg_match_all( '/./us', $s );
}

$root = __DIR__ . '/../';
$pg   = file_get_contents( $root . 'page-ai-search.php' );
$ov   = file_get_contents( $root . 'inc/seo-path-overrides.php' );
if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', $root );
}
require_once $root . 'inc/seo-path-overrides.php';
$meta = hashbox_seo_path_overrides()['services/ai-search']['description'];

// 1. Meta: <=155, keeps the keyword and the approved price phrase.
ais_expect( ais_len( $meta ) <= 155, 'meta description must be 155 characters or fewer, got ' . ais_len( $meta ) );
ais_expect( false !== strpos( $meta, 'รับทำ AI Search (GEO/AEO)' ), 'meta must keep the primary keyword' );
ais_expect( false !== strpos( $meta, 'เริ่ม 29,900 บาท/เดือน ก่อน VAT 7%' ), 'meta must keep the approved price phrase unchanged' );
ais_expect( false !== strpos( $meta, 'ไม่รับประกัน' ), 'meta must keep the no-guarantee wording' );

// 2. H1 unchanged and single.
ais_expect( 1 === substr_count( $pg, '<h1' ), 'exactly one H1' );
ais_expect( false !== strpos( $pg, '<h1 class="hb-hero__title">รับทำ AI Search<br><em>AEO / GEO พร้อมปรับเว็บไซต์</em><br>ให้ค้นพบผ่าน Google และ AI</h1>' ), 'H1 must stay as approved' );

// 3. Answer box is answer-first and speakable-compatible (#answer p.hb-lead).
ais_expect( 1 === preg_match( '/id="answer".*?<p class="hb-lead"[^>]*>\s*<strong>(รับทำ AI Search คือ[^<]+)<\/strong>(.*?)<\/p>/us', $pg, $a ), 'answer box must open with "รับทำ AI Search คือ"' );
ais_expect( false !== strpos( $a[1] . $a[2], 'ไม่รับประกัน' ), 'answer must keep the no-guarantee wording' );
ais_expect( false !== strpos( $a[2], 'AEO' ) && false !== strpos( $a[2], 'GEO' ), 'answer must name AEO and GEO' );

// 4. Section order: scope -> process -> measurement -> proof -> deliverable example -> difference -> platforms -> pricing.
$ids = array( 'answer', 'implementation', 'process', 'measure', 'proof', 'sample-report', 'difference', 'platforms', 'pricing' );
$pos = array();
foreach ( $ids as $id ) {
    $p = strpos( $pg, 'id="' . $id . '"' );
    ais_expect( false !== $p, 'missing section #' . $id );
    $pos[] = $p;
}
$sorted = $pos;
sort( $sorted );
ais_expect( $pos === $sorted, 'sections must follow the planned order' );

// 5. Measurement section names the two headline metrics and links the metrics guide.
$measure = substr( $pg, strpos( $pg, 'id="measure"' ), strpos( $pg, 'id="sample-report"' ) - strpos( $pg, 'id="measure"' ) );
ais_expect( false !== strpos( $measure, 'อัตราการถูกอ้างอิง (Citation Rate)' ), 'measure must name citation rate' );
ais_expect( false !== strpos( $measure, 'ส่วนแบ่งการถูกอ้างอิง (Share of Voice)' ) && false !== strpos( $measure, 'แยกรายแพลตฟอร์ม' ), 'measure must define share of voice per AI' );
ais_expect( false !== strpos( $measure, '/ai-search-metrics-thailand-2026/' ), 'measure must link the metrics guide' );
ais_expect( 0 === preg_match( '/\d+\s*%|\d+\s*คำตอบ|\d+\s*คำถาม/u', $measure ), 'measure copy must carry no result numbers' );
ais_expect( 2 === substr_count( $measure, '× 100' ), 'both formulas must express percentages' );

// 6. FAQ: one array feeds the accordion and FAQPage; new questions present.
ais_expect( 1 === preg_match( '/\$faqs = array\((.*?)\n\);/us', $pg, $f ), 'faq array not found' );
ais_expect( 10 === substr_count( $f[1], "array( 'q' =>" ), 'FAQ must have 10 questions' );
foreach ( array( 'AEO กับ GEO ต่างกันอย่างไร?', 'GEO ต่างจาก SEO อย่างไร?', 'วัดผล AI Search และการที่แบรนด์ถูก AI อ้างอิงอย่างไร?' ) as $q ) {
    ais_expect( false !== strpos( $f[1], $q ), 'missing FAQ: ' . $q );
}
ais_expect( false !== strpos( $pg, "foreach ( \$faqs as \$f )" ) && false !== strpos( $pg, "'text' => \$f['a']" ), 'FAQPage must read $faqs' );
ais_expect( false !== strpos( $f[1], 'ราคาขึ้นกับจำนวนหน้า ความซับซ้อนของระบบ งานเนื้อหา และสิทธิ์เข้าถึง' ), 'price FAQ must carry the scope factors' );
ais_expect( false === strpos( $f[1], '29,900 บาทต่อเดือน ไม่รวม VAT 7%' ) || 1 === substr_count( $f[1], '29,900' ), 'price must stay in one FAQ only' );

// 7. Routes and wording that must not move.
ais_expect( 0 === strpos( $pg, "<?php\n/**" ) && false !== strpos( $pg, "/?service=ai-search#contact" ), 'form route must stay' );
ais_expect( false === strpos( $pg, "home_url( '/#contact' )" ), 'contact CTAs must keep service context' );
ais_expect( false === strpos( $pg, 'พี่ตั้ม' ) && false === strpos( $ov, 'พี่ตั้ม' ), 'no internal nickname in copy' );
ais_expect( false === strpos( $pg, 'gtag(' ) && false === strpos( $pg, 'dataLayer' ), 'GTM work is out of scope' );
foreach ( array( '/จ้างทำ-ai-search-ราคา-2026/', '/geo-ai-search-optimization-2026/', '/aeo-คืออะไร-2026/', '/ai-search-metrics-thailand-2026/', '/services/seo/' ) as $link ) {
    ais_expect( false !== strpos( $pg, $link ), 'missing link ' . $link );
}

echo "AI Search copy: meta " . ais_len( $meta ) . " chars, answer-first box, measurement and deliverable example before platforms, FAQ and schema share one array, routes untouched.\n";
