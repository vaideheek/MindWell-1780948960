<?php
// Always start breadcrumb with Home
$trail = [
  'home' => 'Home'
];

// Section pages
$sections = [
  'articles' => 'Articles',
  'resources' => 'Resources',
  'faq'       => 'FAQ',
  'about'     => 'About',
  'contact'   => 'Contact',
  'dashboard' => 'Dashboard',
  'dashboard-dark' => 'Dashboard'
];

// If we're in a section, add it
if (!empty($current) && isset($sections[$current])) {
    $trail[$current] = $sections[$current];
}

// Sub-page (e.g. single article or resource detail)
// Detect from query string (example: ?p=article&id=stress)
if ($current === 'article' && !empty($_GET['id'])) {
    // Normally you'd fetch the title from DB, but for now just use ID
    // Replace this with a real lookup later
    $title = ucfirst(str_replace('-', ' ', $_GET['id']));
    $trail['article'] = $title;
}

// Render breadcrumb
if (!empty($trail)) {
    echo '<nav class="breadcrumb my-2" aria-label="breadcrumb">';
    $i = 0; $count = count($trail);
    foreach ($trail as $key => $label) {
        $i++;
        if ($i < $count) {
            echo '<a href="?p='.$key.'">'.$label.'</a> &gt; ';
        } else {
            echo '<span>'.$label.'</span>';
        }
    }
    echo '</nav>';
}
?>
