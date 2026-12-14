<?php

$productDir = dirname(__DIR__).'/public/images/products';
$categoryDir = dirname(__DIR__).'/public/images/categories';
if (! is_dir($productDir)) {
    mkdir($productDir, 0777, true);
}
if (! is_dir($categoryDir)) {
    mkdir($categoryDir, 0777, true);
}

function carSvg(array $o): string
{
    $bg1 = $o['bg1'];
    $bg2 = $o['bg2'];
    $body = $o['body'];
    $body2 = $o['body2'];
    $accent = $o['accent'];
    $glass = $o['glass'];
    $label = htmlspecialchars($o['label']);

    return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 480" width="640" height="480">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="{$bg1}"/>
      <stop offset="100%" stop-color="{$bg2}"/>
    </linearGradient>
    <linearGradient id="body" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0%" stop-color="{$body2}"/>
      <stop offset="100%" stop-color="{$body}"/>
    </linearGradient>
    <filter id="shadow" x="-20%" y="-20%" width="140%" height="140%">
      <feDropShadow dx="0" dy="10" stdDeviation="8" flood-color="#000" flood-opacity="0.35"/>
    </filter>
  </defs>
  <rect width="640" height="480" fill="url(#bg)"/>
  <ellipse cx="320" cy="390" rx="220" ry="22" fill="#000" opacity="0.22"/>
  <g filter="url(#shadow)">
    <path d="M90 300 C110 250 160 210 230 195 L280 145 H420 L480 195 C540 205 575 245 585 300 Z" fill="url(#body)"/>
    <path d="M285 150 L310 195 H470 L415 150 Z" fill="{$glass}" opacity="0.9"/>
    <rect x="300" y="152" width="8" height="40" fill="#1a1a1a" opacity="0.35"/>
    <path d="M90 300 H585 L560 330 H115 Z" fill="{$body}"/>
    <rect x="140" y="278" width="70" height="14" rx="4" fill="{$accent}"/>
    <rect x="430" y="278" width="80" height="14" rx="4" fill="{$accent}"/>
    <circle cx="175" cy="330" r="42" fill="#1a1a1a"/>
    <circle cx="175" cy="330" r="24" fill="#cfcfcf"/>
    <circle cx="175" cy="330" r="10" fill="#333"/>
    <circle cx="500" cy="330" r="42" fill="#1a1a1a"/>
    <circle cx="500" cy="330" r="24" fill="#cfcfcf"/>
    <circle cx="500" cy="330" r="10" fill="#333"/>
  </g>
  <text x="320" y="70" text-anchor="middle" font-family="Arial, sans-serif" font-size="28" font-weight="700" fill="#fff">{$label}</text>
</svg>
SVG;
}

function trackSvg(array $o): string
{
    $bg1 = $o['bg1'];
    $bg2 = $o['bg2'];
    $track = $o['track'];
    $accent = $o['accent'];
    $label = htmlspecialchars($o['label']);

    return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 480" width="640" height="480">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="{$bg1}"/>
      <stop offset="100%" stop-color="{$bg2}"/>
    </linearGradient>
  </defs>
  <rect width="640" height="480" fill="url(#bg)"/>
  <path d="M90 340 C90 200 220 120 320 120 C420 120 550 200 550 340" fill="none" stroke="{$track}" stroke-width="48" stroke-linecap="round"/>
  <path d="M90 340 C90 200 220 120 320 120 C420 120 550 200 550 340" fill="none" stroke="#fff" stroke-width="6" stroke-dasharray="18 16" opacity="0.8"/>
  <rect x="250" y="250" width="140" height="70" rx="18" fill="{$accent}"/>
  <rect x="268" y="266" width="50" height="28" rx="6" fill="#1a1a1a" opacity="0.35"/>
  <circle cx="278" cy="332" r="16" fill="#1a1a1a"/>
  <circle cx="362" cy="332" r="16" fill="#1a1a1a"/>
  <text x="320" y="70" text-anchor="middle" font-family="Arial, sans-serif" font-size="28" font-weight="700" fill="#fff">{$label}</text>
</svg>
SVG;
}

$products = [
    'redline-racer' => ['type' => 'car', 'label' => 'Redline Racer', 'bg1' => '#1a0a0a', 'bg2' => '#3b0d0d', 'body' => '#c1121f', 'body2' => '#ff4d4d', 'accent' => '#ffb703', 'glass' => '#8ecae6'],
    'night-burner' => ['type' => 'car', 'label' => 'Night Burner', 'bg1' => '#070712', 'bg2' => '#1b1033', 'body' => '#3a0ca3', 'body2' => '#7209b7', 'accent' => '#4cc9f0', 'glass' => '#90e0ef'],
    'city-loop-track' => ['type' => 'track', 'label' => 'City Loop Track', 'bg1' => '#102027', 'bg2' => '#1b4332', 'track' => '#343a40', 'accent' => '#ff9f1c'],
    'turbo-jump-set' => ['type' => 'track', 'label' => 'Turbo Jump Set', 'bg1' => '#1d0208', 'bg2' => '#3d0814', 'track' => '#212529', 'accent' => '#e63946'],
    'gold-chase-edition' => ['type' => 'car', 'label' => 'Gold Chase', 'bg1' => '#1a1408', 'bg2' => '#3d2b0b', 'body' => '#b8860b', 'body2' => '#ffd60a', 'accent' => '#fff1a8', 'glass' => '#caf0f8'],
    'carbon-fiber-gt' => ['type' => 'car', 'label' => 'Carbon Fiber GT', 'bg1' => '#0b0b0b', 'bg2' => '#1f1f1f', 'body' => '#212529', 'body2' => '#6c757d', 'accent' => '#00f5d4', 'glass' => '#48cae4'],
    'muscle-thunderbolt' => ['type' => 'car', 'label' => 'Thunderbolt', 'bg1' => '#1a0e04', 'bg2' => '#3d1f07', 'body' => '#e85d04', 'body2' => '#ff9e00', 'accent' => '#ffd166', 'glass' => '#90e0ef'],
    'classic-roadster' => ['type' => 'car', 'label' => 'Classic Roadster', 'bg1' => '#0d1b2a', 'bg2' => '#1b263b', 'body' => '#1d3557', 'body2' => '#457b9d', 'accent' => '#e9c46a', 'glass' => '#a8dadc'],
    'placeholder' => ['type' => 'car', 'label' => 'VergeFlow', 'bg1' => '#111', 'bg2' => '#222', 'body' => '#ff6a00', 'body2' => '#ffb300', 'accent' => '#fff', 'glass' => '#caf0f8'],
];

foreach ($products as $slug => $opts) {
    $svg = $opts['type'] === 'track' ? trackSvg($opts) : carSvg($opts);
    file_put_contents("$productDir/{$slug}.svg", $svg);
    echo "Wrote products/{$slug}.svg\n";
}

$categories = [
    'hot-wheels' => ['type' => 'car', 'label' => 'Hot Wheels', 'bg1' => '#1a0505', 'bg2' => '#3b0d0d', 'body' => '#d00000', 'body2' => '#ff5400', 'accent' => '#ffd60a', 'glass' => '#90e0ef'],
    'track-sets' => ['type' => 'track', 'label' => 'Track Sets', 'bg1' => '#102027', 'bg2' => '#14213d', 'track' => '#2b2d42', 'accent' => '#fca311'],
    'premium' => ['type' => 'car', 'label' => 'Premium', 'bg1' => '#1a1408', 'bg2' => '#3d2b0b', 'body' => '#c9a227', 'body2' => '#ffe066', 'accent' => '#fff', 'glass' => '#caf0f8'],
];

foreach ($categories as $slug => $opts) {
    $svg = $opts['type'] === 'track' ? trackSvg($opts) : carSvg($opts);
    file_put_contents("$categoryDir/{$slug}.svg", $svg);
    echo "Wrote categories/{$slug}.svg\n";
}

echo "Done\n";
