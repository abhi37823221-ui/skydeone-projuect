<?php
require_once 'includes/auth.php';
$pageTitle = 'About Us';
$activeNav = 'me';
$subPage   = true;
$subTitle  = 'About Us';

// Stored content override from admin
$storedContent = getSetting('about_us_content','');

include 'includes/header.php';
?>

<!-- PRODUCT IMAGE - use uploaded file or show placeholder -->
<?php
$aboutImgPath = dirname(__FILE__).'/uploads/about_banner.jpg';
$aboutImgPathPng = dirname(__FILE__).'/uploads/about_banner.png';
if(file_exists($aboutImgPath)):
?>
  <img src="<?= BASE_URL ?>/uploads/about_banner.jpg" alt="Molto Products" class="page-banner" style="max-height:200px;object-fit:cover">
<?php elseif(file_exists($aboutImgPathPng)): ?>
  <img src="<?= BASE_URL ?>/uploads/about_banner.png" alt="Molto Products" class="page-banner" style="max-height:200px;object-fit:cover">
<?php else: ?>
  <div style="width:100%;height:200px;background:linear-gradient(135deg,#0f7a37 0%,#22c55e 55%,#38bdf8 100%);border-radius:18px;margin-bottom:16px;display:flex;align-items:center;justify-content:center">
    <span style="color:rgba(255,255,255,.4);font-size:13px">Upload about_banner.jpg to /uploads/</span>
  </div>
<?php endif; ?>

<div style="background:#fff;border-radius:var(--r);padding:20px;box-shadow:var(--sh)">

  <?php if($storedContent): ?>
    <?php
    // Admin-customized content
    $paragraphs = array_filter(explode("\n\n", $storedContent));
    echo '<div style="font-size:18px;font-weight:700;color:var(--primary);margin-bottom:14px">My Motto Brand</div>';
    foreach($paragraphs as $para){
        $para = trim($para);
        if(!$para) continue;
        if(strpos($para,'My Motto focuses on quality')!==false || strpos($para,'focuses on quality')!==false){
            echo '<div style="border-left:4px solid var(--primary);background:rgba(22,163,74,.06);border-radius:0 8px 8px 0;padding:14px;margin:14px 0;font-size:13px;color:var(--t2);line-height:1.8">';
            echo nl2br(clean($para));
            echo '</div>';
        } else {
            $html = clean($para);
            $html = preg_replace('/\*\*(.+?)\*\*/','<strong>$1</strong>',$html);
            echo '<p style="font-size:14px;color:var(--t2);line-height:1.9;margin-bottom:14px">'.$html.'</p>';
        }
    }
    ?>
  <?php else: ?>
    <!-- DEFAULT FULL CONTENT matching screenshots exactly -->
    <div style="font-size:18px;font-weight:700;color:var(--primary);margin-bottom:14px">My Motto Brand</div>

    <p style="font-size:14px;color:var(--t2);line-height:1.9;margin-bottom:14px">
      My Motto is a growing snack brand known for delivering delicious, high-quality wafer products filled with rich and creamy flavors. The brand focuses on taste, freshness, and satisfying crunch in every bite.
    </p>

    <p style="font-size:14px;color:var(--t2);line-height:1.9;margin-bottom:14px">
      Built with a vision to provide enjoyable and affordable treats, My Motto combines modern production techniques with carefully selected ingredients to maintain consistent quality and flavor.
    </p>

    <div style="border-left:4px solid var(--primary);background:rgba(22,163,74,.06);border-radius:0 8px 8px 0;padding:14px;margin:14px 0;font-size:13px;color:var(--t2);line-height:1.8">
      My Motto focuses on quality ingredients, hygienic production, and innovative flavors — ensuring every product is tasty, fresh, and enjoyable for all age groups.
    </div>

    <p style="font-size:14px;color:var(--t2);line-height:1.9;margin-bottom:14px">
      The brand offers a variety of cream-filled wafer options including chocolate, cocoa, hazelnut, strawberry, and other exciting flavors — designed to deliver a perfect balance of crunch and smooth cream.
    </p>

    <p style="font-size:14px;color:var(--t2);line-height:1.9;margin-bottom:14px">
      With attractive packaging and a strong distribution network, My Motto products are easily available in retail stores, supermarkets, and local markets — making it convenient for customers to enjoy their favorite snack anytime.
    </p>

    <p style="font-size:14px;color:var(--t2);line-height:1.9;margin-bottom:14px">
      Driven by customer satisfaction and continuous improvement, My Motto aims to expand its product range while maintaining taste, affordability, and quality standards.
    </p>

    <p style="font-size:14px;color:var(--t2);line-height:1.9;margin-bottom:0">
      <strong>Thank you for choosing My Motto</strong> — a brand dedicated to flavor, quality, and delightful snacking moments.
    </p>
  <?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>
