<?php
/**
 * /services/ai-consulting/ refresh (2026-12-10).
 *
 * Keyword plan: title and H1 start with "ที่ปรึกษา AI สำหรับธุรกิจ"; "ให้คำปรึกษา AI"
 * appears once in the answer box; the phrase "บริการให้คำปรึกษา AI Solution" (owned
 * by /ai-solution-consulting-guide-2026/) is gone from the page and its meta; the
 * examples and the Paolo Auto Car case sit right after the answer; FAQ and FAQPage
 * schema read the same array; CTA stays on the audit form.
 */
error_reporting( E_ALL );

function aic_expect( $condition, $message ) {
    if ( ! $condition ) {
        throw new RuntimeException( $message );
    }
}
function aic_len( $s ) {
    return preg_match_all( '/./us', $s );
}

$root = __DIR__ . '/../';
$fn   = file_get_contents( $root . 'functions.php' );
$pg   = file_get_contents( $root . 'page-ai-consulting.php' );
$csv  = file_get_contents( $root . 'docs/seo-plan-2026-08-service-restructure/KEYWORD-DB.csv' );
$lead = 'ที่ปรึกษา AI สำหรับธุรกิจ';
$owned_by_guide = 'บริการให้คำปรึกษา AI Solution';

// 1. Meta map entry.
$start = strpos( $fn, "'ai-consulting' => array(" );
aic_expect( false !== $start, 'ai-consulting meta map entry not found' );
$entry = substr( $fn, $start, strpos( $fn, '),', $start ) - $start );
aic_expect( 1 === preg_match( "/'title'\\s*=>\\s*'([^']+)'/u", $entry, $t ), 'map title not found' );
aic_expect( 1 === preg_match( "/'description'\\s*=>\\s*'([^']+)'/u", $entry, $d ), 'map description not found' );
$title = $t[1];
$meta  = $d[1];
aic_expect( 0 === strpos( $title, $lead ), 'title must start with ' . $lead );
aic_expect( aic_len( $title ) <= 60, 'title must be 60 characters or fewer, got ' . aic_len( $title ) );
aic_expect( false === strpos( $title, $owned_by_guide ) && false === strpos( $title, 'ปรึกษาทำระบบ' ), 'title must not carry the guide phrases' );
aic_expect( 0 === strpos( $meta, $lead ), 'meta description must start with ' . $lead );
aic_expect( aic_len( $meta ) <= 155, 'meta description must be 155 characters or fewer, got ' . aic_len( $meta ) );
aic_expect( false === strpos( $meta, $owned_by_guide ), 'meta description must not carry the guide phrase' );
aic_expect( false !== strpos( $meta, '60,000 บาท' ) && false !== strpos( $meta, 'คุยฟรี 30 นาที' ), 'meta keeps the price and the free screening call' );

// 2. Service schema description equals the meta description.
aic_expect( 1 === preg_match( "/^\\\$desc = '([^']+)';/mu", $pg, $sd ), '$desc not found' );
aic_expect( $sd[1] === $meta, '$desc (Service schema) must equal the meta description' );

// 3. H1 and answer box.
aic_expect( 1 === preg_match( '/<h1 class="hb-hero__title">(.*?)<\/h1>/us', $pg, $h1 ), 'H1 not found' );
$h1_text = trim( preg_replace( '/\s+/u', ' ', strip_tags( str_replace( '<br>', ' ', $h1[1] ) ) ) );
aic_expect( 0 === strpos( $h1_text, $lead ), 'H1 must start with ' . $lead . ', got ' . $h1_text );
aic_expect( 1 === preg_match( '/id="answer".*?<\/section>/us', $pg, $ans ), 'answer box not found' );
aic_expect( 1 === substr_count( $ans[0], 'ให้คำปรึกษา AI' ), 'answer box must carry ให้คำปรึกษา AI exactly once' );
aic_expect( 0 === strpos( trim( strip_tags( preg_replace( '/^.*?<strong>/us', '<strong>', $ans[0] ) ) ), $lead ), 'answer box must open with ' . $lead );

// 4. The guide's phrase is gone from the page markup (comments aside).
$markup = preg_replace( '/\/\*.*?\*\//us', '', $pg );
$markup = preg_replace( '/^\s*\/\/.*$/mu', '', $markup );
aic_expect( false === strpos( $markup, $owned_by_guide ), 'page must not repeat ' . $owned_by_guide );

// 5. Section order: answer, examples (+ Paolo case), then the problem section.
$p_answer  = strpos( $pg, 'id="answer"' );
$p_example = strpos( $pg, 'id="solution-examples"' );
$p_paolo   = strpos( $pg, 'id="case-paolo-auto-car"' );
$p_problem = strpos( $pg, 'ทำไมหลายโปรเจกต์ AI ไปไม่ถึง Production' );
aic_expect( $p_answer < $p_example && $p_example < $p_paolo && $p_paolo < $p_problem, 'order must be answer → examples → Paolo case → problem' );
aic_expect( 1 === substr_count( $pg, "home_url( '/work/paolo-auto-car/' )" ), 'exactly one link to the Paolo case' );
aic_expect( false !== strpos( $pg, 'ณ 11 ต.ค. 2026 ยังอยู่ระหว่างส่งมอบและยังไม่เปิดใช้กับข้อมูลจริง' ), 'Paolo Phase 2 must keep the owner status wording' );
aic_expect( false !== strpos( $pg, 'ไม่ใช้ AI' ), 'Phase 1 must be described as not using AI' );
foreach ( array( 'AutoBot', 'ลดลง', 'เพิ่มขึ้น', 'จังหวัด' ) as $banned ) {
    $case_block = substr( $pg, $p_paolo, strpos( $pg, '</div>', $p_paolo ) - $p_paolo );
    aic_expect( false === strpos( $case_block, $banned ), 'Paolo block must not contain ' . $banned );
}

// 6. Required links, CTA and anchors.
foreach ( array( "'/services/'", "'/ai-solution-consulting-guide-2026/'", "'/ai-agent-rag-chatbot-thailand-2026/'", "'/บริษัทที่ปรึกษา-ai-ไทย-2026/'" ) as $path ) {
    aic_expect( false !== strpos( $pg, "home_url( $path )" ), 'missing link ' . $path );
}
aic_expect( 3 <= substr_count( $pg, "home_url( '/ai-workflow-audit/#audit-form' )" ), 'CTA must keep pointing at the audit form' );
aic_expect( false === strpos( $pg, 'GTM' ) && false === strpos( $pg, 'dataLayer' ), 'no tracking changes on this page' );

// 7. FAQ: the four new questions exist, and the schema reads the same array.
foreach ( array( 'เริ่มใช้ AI ในธุรกิจอย่างไร', 'ต้องเตรียมข้อมูลอะไรก่อนคุยกับที่ปรึกษา AI', 'LINE Chatbot กับ AI Agent ต่างกันอย่างไร', 'คนควรตรวจคำตอบตรงจุดไหน' ) as $q ) {
    aic_expect( 1 === substr_count( $pg, "'q' => '" . $q ) || 1 === preg_match( "/'q' => '[^']*" . preg_quote( $q, '/' ) . "/u", $pg ), 'FAQ question missing: ' . $q );
}
aic_expect( 1 === substr_count( $pg, 'foreach ( $faqs as $f ) {' ), 'FAQPage schema must loop over $faqs' );
aic_expect( 1 === substr_count( $pg, 'foreach ( $faqs as $i => $f ) :' ), 'visible FAQ must loop over $faqs' );
aic_expect( 19 === preg_match_all( "/^    array\\( 'q' => /m", $pg ), 'FAQ count changed unexpectedly' );

// 8. KEYWORD-DB rows from the cluster report §3.
$rows = array();
foreach ( preg_split( '/\r?\n/', trim( $csv ) ) as $line ) {
    $rows[] = str_getcsv( $line, ',', '"', '' );
}
aic_expect( 18 === count( $rows[0] ), 'KEYWORD-DB header must keep 18 columns' );
foreach ( $rows as $i => $r ) {
    aic_expect( 18 === count( $r ), 'KEYWORD-DB row ' . ( $i + 1 ) . ' must have 18 columns' );
}
$want = array(
    array( 'ให้คำปรึกษา ai', '/services/ai-consulting/', '41', '22.1' ),
    array( 'รับทำ ai search', '/services/ai-search/', '341', '29.1' ),
    array( 'รับทำ geo', '/services/ai-search/', '264', '36.0' ),
    array( 'รับทำ ai agent', '/ai-agent-rag-chatbot-thailand-2026/', '19', '9.5' ),
);
foreach ( $want as $w ) {
    $found = 0;
    foreach ( $rows as $r ) {
        if ( $r[2] === $w[0] && $r[7] === $w[1] && $r[16] === $w[2] && $r[17] === $w[3] ) {
            $found++;
        }
    }
    aic_expect( 1 === $found, 'KEYWORD-DB row missing or duplicated: ' . $w[0] );
}
$super = 0;
foreach ( $rows as $r ) {
    if ( 'บริการให้คำปรึกษา ai solution' === $r[2] && '/services/ai-consulting/' === $r[7] ) {
        $super += false !== strpos( $r[15], 'SUPERSEDED' ) ? 1 : 0;
    }
}
aic_expect( 1 === $super, 'row 72 must stay SUPERSEDED' );

echo "AI consulting copy: title and H1 lead with ที่ปรึกษา AI สำหรับธุรกิจ, answer carries ให้คำปรึกษา AI once, guide phrase removed, Paolo case after the answer, FAQ and schema share one array, KEYWORD-DB rows present.\n";
