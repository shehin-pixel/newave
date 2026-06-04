<?php
session_start();
require_once __DIR__ . '/catalog_helpers.php';
require_once __DIR__ . '/account_menu.php';
$cartCount = array_sum(array_column($_SESSION['cart'] ?? [], 'quantity'));
$authUser = $_SESSION['auth_user'] ?? null;

$query = trim($_GET['q'] ?? '');

$products = [
    ['name' => 'Hero Edit Striped Shirt', 'category' => 'Shirts', 'collection' => 'Stripes', 'price' => '₹1,299', 'color' => 'Grey / White', 'sizes' => 'S M L XL', 'image' => 'assets/shirt-page-hero-model.jpg', 'url' => 'shirts.php'],
    ['name' => 'Linear Oxford Shirt', 'category' => 'Shirts', 'collection' => 'Plain', 'price' => '₹999', 'color' => 'White', 'sizes' => 'S M L XL XXL', 'image' => 'https://images.unsplash.com/photo-1512436991641-6745cdb1723f?auto=format&fit=crop&w=900&q=80', 'url' => 'shirts.php'],
    ['name' => 'Dune Linen Camp Shirt', 'category' => 'Shirts', 'collection' => 'Linen', 'price' => '₹1,499', 'color' => 'Sand', 'sizes' => 'M L XL', 'image' => 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?auto=format&fit=crop&w=900&q=80', 'url' => 'shirts.php'],
    ['name' => 'Metro Checked Overshirt', 'category' => 'Shirts', 'collection' => 'Checks', 'price' => '₹1,699', 'color' => 'Charcoal', 'sizes' => 'S M L XL', 'image' => 'https://images.unsplash.com/photo-1603252109303-2751441dd157?auto=format&fit=crop&w=900&q=80', 'url' => 'shirts.php'],
    ['name' => 'Mosaic Printed Shirt', 'category' => 'Shirts', 'collection' => 'Printed', 'price' => '₹1,199', 'color' => 'Black', 'sizes' => 'S M L XL', 'image' => 'https://images.unsplash.com/photo-1607345366928-199ea26cfe3e?auto=format&fit=crop&w=900&q=80', 'url' => 'shirts.php'],
    ['name' => 'Indigo Denim Utility Shirt', 'category' => 'Shirts', 'collection' => 'Denim', 'price' => '₹1,599', 'color' => 'Indigo', 'sizes' => 'S M L XL', 'image' => 'https://images.unsplash.com/photo-1578932750294-f5075e85f44a?auto=format&fit=crop&w=900&q=80', 'url' => 'shirts.php'],
    ['name' => 'Linear Straight Fit Jeans', 'category' => 'Pants', 'collection' => 'Jeans', 'price' => '₹1,499', 'color' => 'Washed Blue', 'sizes' => '28 30 32 34 36', 'image' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?auto=format&fit=crop&w=900&q=80', 'url' => 'pants.php'],
    ['name' => 'Signature Formal Trousers', 'category' => 'Pants', 'collection' => 'Formals', 'price' => '₹1,999', 'color' => 'Charcoal', 'sizes' => '30 32 34 36 38', 'image' => 'assets/formal-pants.jpg', 'url' => 'pants.php'],
    ['name' => 'Urban Utility Cargo Pants', 'category' => 'Pants', 'collection' => 'Cargo', 'price' => '₹1,699', 'color' => 'Olive', 'sizes' => 'S M L XL XXL', 'image' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=900&q=80', 'url' => 'pants.php'],
    ['name' => 'Wide Leg Baggy Denim', 'category' => 'Pants', 'collection' => 'Baggy', 'price' => '₹1,899', 'color' => 'Ice Blue', 'sizes' => '28 30 32 34 36', 'image' => 'https://images.unsplash.com/photo-1555689502-c4b22d76c56f?auto=format&fit=crop&w=900&q=80', 'url' => 'pants.php'],
    ['name' => 'Dune Linen Pants', 'category' => 'Pants', 'collection' => 'Linen', 'price' => '₹1,499', 'color' => 'Sand', 'sizes' => 'S M L XL', 'image' => 'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?auto=format&fit=crop&w=900&q=80', 'url' => 'pants.php'],
    ['name' => 'Core Heavyweight Tee', 'category' => 'T-Shirts', 'collection' => 'Plain', 'price' => '₹499', 'color' => 'Black', 'sizes' => 'S M L XL XXL', 'image' => 'assets/tshirt-model.jpg', 'url' => 'tshirts.php'],
    ['name' => 'Jacquard Half-Zip Polo', 'category' => 'T-Shirts', 'collection' => 'Polo', 'price' => '₹1,199', 'color' => 'Ivory', 'sizes' => 'S M L XL', 'image' => 'https://images.unsplash.com/photo-1562157873-818bc0726f68?auto=format&fit=crop&w=900&q=80', 'url' => 'tshirts.php'],
    ['name' => 'Oversized Drop Shoulder Tee', 'category' => 'T-Shirts', 'collection' => 'Oversized', 'price' => '₹799', 'color' => 'Charcoal', 'sizes' => 'M L XL XXL', 'image' => 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?auto=format&fit=crop&w=900&q=80', 'url' => 'tshirts.php'],
    ['name' => 'Vintage Graphic Tee', 'category' => 'T-Shirts', 'collection' => 'Printed', 'price' => '₹899', 'color' => 'Washed Navy', 'sizes' => 'S M L XL', 'image' => 'https://images.unsplash.com/photo-1523398002811-999ca8dec234?auto=format&fit=crop&w=900&q=80', 'url' => 'tshirts.php'],
    ['name' => 'Black Two-Piece Suit', 'category' => 'Formals', 'collection' => 'Suits', 'price' => '₹4,999', 'color' => 'Black', 'sizes' => '38 40 42 44', 'image' => 'assets/formal-suit-model.jpg', 'url' => 'formals.php'],
    ['name' => 'Crisp White Formal Shirt', 'category' => 'Formals', 'collection' => 'Formal Shirts', 'price' => '₹1,299', 'color' => 'White', 'sizes' => 'S M L XL XXL', 'image' => 'https://images.unsplash.com/photo-1594938298603-c8148c4dae35?auto=format&fit=crop&w=900&q=80', 'url' => 'formals.php'],
    ['name' => 'Navy Structured Blazer', 'category' => 'Formals', 'collection' => 'Blazers', 'price' => '₹3,499', 'color' => 'Navy', 'sizes' => '38 40 42 44', 'image' => 'https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=900&q=80', 'url' => 'formals.php'],
    ['name' => 'Black Satin Occasion Shirt', 'category' => 'Formals', 'collection' => 'Occasion Wear', 'price' => '₹1,799', 'color' => 'Black', 'sizes' => 'S M L XL', 'image' => 'https://images.unsplash.com/photo-1611312449408-fcece27cdbb7?auto=format&fit=crop&w=900&q=80', 'url' => 'formals.php'],
    ['name' => 'Archive Cuban Collar Shirt', 'category' => 'Vintage', 'collection' => 'Vintage Shirts', 'price' => '₹1,499', 'color' => 'Olive Print', 'sizes' => 'M L XL', 'image' => 'https://images.unsplash.com/photo-1617137968427-85924c800a22?auto=format&fit=crop&w=900&q=80', 'url' => 'vintage.php'],
    ['name' => 'Washed Blue Straight Jeans', 'category' => 'Vintage', 'collection' => 'Vintage Pants', 'price' => '₹1,399', 'color' => 'Vintage Blue', 'sizes' => '28 30 32 34 36', 'image' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?auto=format&fit=crop&w=900&q=80', 'url' => 'vintage.php'],
    ['name' => 'Olive Utility Cargo Pants', 'category' => 'Vintage', 'collection' => 'Workwear', 'price' => '₹1,699', 'color' => 'Olive', 'sizes' => 'S M L XL XXL', 'image' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=900&q=80', 'url' => 'vintage.php'],
    ['name' => 'Heritage Cuban Collar', 'category' => 'Shirts', 'collection' => 'Printed', 'price' => '₹1,399', 'color' => 'Olive', 'sizes' => 'M L XL XXL', 'image' => 'https://images.unsplash.com/photo-1617137968427-85924c800a22?auto=format&fit=crop&w=900&q=80', 'url' => 'shirts.php'],
    ['name' => 'Archive Flannel Check', 'category' => 'Shirts', 'collection' => 'Checks', 'price' => '₹1,099', 'color' => 'Navy / Rust', 'sizes' => 'S M L XL XXL', 'image' => 'https://images.unsplash.com/photo-1589310243389-96a5483213a8?auto=format&fit=crop&w=900&q=80', 'url' => 'shirts.php'],
    ['name' => 'Essential Black Shirt', 'category' => 'Shirts', 'collection' => 'Plain', 'price' => '₹899', 'color' => 'Black', 'sizes' => 'S M L XL', 'image' => 'https://images.unsplash.com/photo-1620012253295-c15cc3e65df4?auto=format&fit=crop&w=900&q=80', 'url' => 'shirts.php'],
    ['name' => 'Stone Embellished Shirt', 'category' => 'Shirts', 'collection' => 'Embroidered', 'price' => '₹1,999', 'color' => 'Light Blue', 'sizes' => 'M L XL XXL', 'image' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=900&q=80', 'url' => 'shirts.php'],
    ['name' => 'Noir Satin Party Shirt', 'category' => 'Shirts', 'collection' => 'Party Wear', 'price' => '₹1,799', 'color' => 'Black', 'sizes' => 'S M L XL', 'image' => 'https://images.unsplash.com/photo-1611312449408-fcece27cdbb7?auto=format&fit=crop&w=900&q=80', 'url' => 'shirts.php'],
    ['name' => 'Washed Twill Overshirt', 'category' => 'Shirts', 'collection' => 'Overshirts', 'price' => '₹1,899', 'color' => 'Khaki', 'sizes' => 'M L XL XXL', 'image' => 'https://images.unsplash.com/photo-1552374196-1ab2a1c593e8?auto=format&fit=crop&w=900&q=80', 'url' => 'shirts.php'],
    ['name' => 'Cedar Corduroy Shirt', 'category' => 'Shirts', 'collection' => 'Overshirts', 'price' => '₹1,499', 'color' => 'Brown', 'sizes' => 'S M L XL', 'image' => 'https://images.unsplash.com/photo-1516257984-b1b4d707412e?auto=format&fit=crop&w=900&q=80', 'url' => 'shirts.php'],
    ['name' => 'Monsoon Floral Shirt', 'category' => 'Shirts', 'collection' => 'Printed', 'price' => '₹1,299', 'color' => 'Navy', 'sizes' => 'S M L XL XXL', 'image' => 'https://images.unsplash.com/photo-1523398002811-999ca8dec234?auto=format&fit=crop&w=900&q=80', 'url' => 'shirts.php'],
    ['name' => 'Ivory Linen Grandad Shirt', 'category' => 'Shirts', 'collection' => 'Linen', 'price' => '₹1,699', 'color' => 'Ivory', 'sizes' => 'S M L XL', 'image' => 'https://images.unsplash.com/photo-1621072156002-e2fccdc0b176?auto=format&fit=crop&w=900&q=80', 'url' => 'shirts.php'],
    ['name' => 'Graph Check Work Shirt', 'category' => 'Shirts', 'collection' => 'Checks', 'price' => '₹1,249', 'color' => 'Grey', 'sizes' => 'M L XL', 'image' => 'https://images.unsplash.com/photo-1503341504253-dff4815485f1?auto=format&fit=crop&w=900&q=80', 'url' => 'shirts.php'],
    ['name' => 'Acane Black Denim', 'category' => 'Pants', 'collection' => 'Jeans', 'price' => '₹1,599', 'color' => 'Black', 'sizes' => '28 30 32 34 36', 'image' => 'https://images.unsplash.com/photo-1473966968600-fa801b869a1a?auto=format&fit=crop&w=900&q=80', 'url' => 'pants.php'],
    ['name' => 'Relaxed Pleated Trousers', 'category' => 'Pants', 'collection' => 'Trousers', 'price' => '₹1,799', 'color' => 'Stone', 'sizes' => '28 30 32 34 36', 'image' => 'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?auto=format&fit=crop&w=900&q=80', 'url' => 'pants.php'],
    ['name' => 'Resort Linen Shorts', 'category' => 'Pants', 'collection' => 'Shorts', 'price' => '₹899', 'color' => 'Ivory', 'sizes' => 'S M L XL', 'image' => 'https://images.unsplash.com/photo-1548883354-94bcfe321cbb?auto=format&fit=crop&w=900&q=80', 'url' => 'pants.php'],
    ['name' => 'Tapered Chino Pants', 'category' => 'Pants', 'collection' => 'Chinos', 'price' => '₹1,299', 'color' => 'Khaki', 'sizes' => '30 32 34 36', 'image' => 'https://images.unsplash.com/photo-1473966968600-fa801b869a1a?auto=format&fit=crop&w=900&q=80', 'url' => 'pants.php'],
    ['name' => 'Midnight Slim Trousers', 'category' => 'Pants', 'collection' => 'Trousers', 'price' => '₹1,699', 'color' => 'Navy', 'sizes' => '30 32 34 36 38', 'image' => 'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?auto=format&fit=crop&w=900&q=80', 'url' => 'pants.php'],
    ['name' => 'Washed Cargo Joggers', 'category' => 'Pants', 'collection' => 'Joggers', 'price' => '₹1,199', 'color' => 'Grey', 'sizes' => 'S M L XL', 'image' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=900&q=80', 'url' => 'pants.php'],
    ['name' => 'Coffee Brown Formal Pants', 'category' => 'Pants', 'collection' => 'Formals', 'price' => '₹1,899', 'color' => 'Coffee', 'sizes' => '30 32 34 36', 'image' => 'assets/formal-pants.jpg', 'url' => 'pants.php'],
    ['name' => 'Vintage Blue Straight Jeans', 'category' => 'Pants', 'collection' => 'Jeans', 'price' => '₹1,399', 'color' => 'Vintage Blue', 'sizes' => '28 30 32 34 36', 'image' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?auto=format&fit=crop&w=900&q=80', 'url' => 'pants.php'],
    ['name' => 'Airy Cotton Lounge Pants', 'category' => 'Pants', 'collection' => 'Linen', 'price' => '₹1,099', 'color' => 'Off White', 'sizes' => 'S M L XL XXL', 'image' => 'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?auto=format&fit=crop&w=900&q=80', 'url' => 'pants.php'],
    ['name' => 'Oversized Skate Pants', 'category' => 'Pants', 'collection' => 'Baggy', 'price' => '₹1,599', 'color' => 'Black', 'sizes' => '28 30 32 34 36', 'image' => 'https://images.unsplash.com/photo-1555689502-c4b22d76c56f?auto=format&fit=crop&w=900&q=80', 'url' => 'pants.php'],
    ['name' => 'Everyday Utility Shorts', 'category' => 'Pants', 'collection' => 'Shorts', 'price' => '₹799', 'color' => 'Olive', 'sizes' => 'S M L XL', 'image' => 'https://images.unsplash.com/photo-1548883354-94bcfe321cbb?auto=format&fit=crop&w=900&q=80', 'url' => 'pants.php'],
    ['name' => 'Essential White Crew', 'category' => 'T-Shirts', 'collection' => 'Plain', 'price' => '₹549', 'color' => 'White', 'sizes' => 'S M L XL', 'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=900&q=80', 'url' => 'tshirts.php'],
    ['name' => 'Textured Chevron Polo', 'category' => 'T-Shirts', 'collection' => 'Textured', 'price' => '₹999', 'color' => 'Khaki', 'sizes' => 'S M L XL', 'image' => 'https://images.unsplash.com/photo-1503341504253-dff4815485f1?auto=format&fit=crop&w=900&q=80', 'url' => 'tshirts.php'],
    ['name' => 'Minimal Logo Tee', 'category' => 'T-Shirts', 'collection' => 'Printed', 'price' => '₹699', 'color' => 'Grey', 'sizes' => 'S M L XL XXL', 'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=900&q=80', 'url' => 'tshirts.php'],
    ['name' => 'Ribbed Knit T-Shirt', 'category' => 'T-Shirts', 'collection' => 'Textured', 'price' => '₹1,099', 'color' => 'Olive', 'sizes' => 'S M L XL', 'image' => 'https://images.unsplash.com/photo-1562157873-818bc0726f68?auto=format&fit=crop&w=900&q=80', 'url' => 'tshirts.php'],
    ['name' => 'Training Dry-Fit Tee', 'category' => 'T-Shirts', 'collection' => 'Activewear', 'price' => '₹799', 'color' => 'Steel Blue', 'sizes' => 'S M L XL', 'image' => 'https://images.unsplash.com/photo-1593030761757-71fae45fa0e7?auto=format&fit=crop&w=900&q=80', 'url' => 'tshirts.php'],
    ['name' => 'Boxy Stone Tee', 'category' => 'T-Shirts', 'collection' => 'Oversized', 'price' => '₹849', 'color' => 'Stone', 'sizes' => 'M L XL', 'image' => 'assets/hero-tshirt-model.jpg', 'url' => 'tshirts.php'],
    ['name' => 'Quarter Zip Sweat Layer', 'category' => 'T-Shirts', 'collection' => 'Sweatshirts & Layers', 'price' => '₹1,499', 'color' => 'Coffee', 'sizes' => 'S M L XL', 'image' => 'https://images.unsplash.com/photo-1516257984-b1b4d707412e?auto=format&fit=crop&w=900&q=80', 'url' => 'tshirts.php'],
    ['name' => 'Everyday Pocket Tee', 'category' => 'T-Shirts', 'collection' => 'Plain', 'price' => '₹599', 'color' => 'Sage', 'sizes' => 'S M L XL XXL', 'image' => 'https://images.unsplash.com/photo-1503341504253-dff4815485f1?auto=format&fit=crop&w=900&q=80', 'url' => 'tshirts.php'],
    ['name' => 'Oxford Blue Dress Shirt', 'category' => 'Formals', 'collection' => 'Office Essentials', 'price' => '₹1,199', 'color' => 'Blue', 'sizes' => 'S M L XL', 'image' => 'https://images.unsplash.com/photo-1593030761757-71fae45fa0e7?auto=format&fit=crop&w=900&q=80', 'url' => 'formals.php'],
    ['name' => 'Coffee Pleated Formal Pants', 'category' => 'Formals', 'collection' => 'Trousers', 'price' => '₹1,899', 'color' => 'Coffee', 'sizes' => '30 32 34 36', 'image' => 'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?auto=format&fit=crop&w=900&q=80', 'url' => 'formals.php'],
    ['name' => 'Ivory Dinner Shirt', 'category' => 'Formals', 'collection' => 'Occasion Wear', 'price' => '₹1,499', 'color' => 'Ivory', 'sizes' => 'S M L XL XXL', 'image' => 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?auto=format&fit=crop&w=900&q=80', 'url' => 'formals.php'],
    ['name' => 'Slim Grey Office Suit', 'category' => 'Formals', 'collection' => 'Suits', 'price' => '₹4,499', 'color' => 'Grey', 'sizes' => '38 40 42 44', 'image' => 'https://images.unsplash.com/photo-1617137968427-85924c800a22?auto=format&fit=crop&w=900&q=80', 'url' => 'formals.php'],
    ['name' => 'Tailored Waistcoat', 'category' => 'Formals', 'collection' => 'Waistcoats', 'price' => '₹1,699', 'color' => 'Charcoal', 'sizes' => '38 40 42 44', 'image' => 'https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=900&q=80', 'url' => 'formals.php'],
    ['name' => 'Minimal Black Dress Shirt', 'category' => 'Formals', 'collection' => 'Formal Shirts', 'price' => '₹1,399', 'color' => 'Black', 'sizes' => 'S M L XL', 'image' => 'https://images.unsplash.com/photo-1594938298603-c8148c4dae35?auto=format&fit=crop&w=900&q=80', 'url' => 'formals.php'],
    ['name' => 'Stone Office Trousers', 'category' => 'Formals', 'collection' => 'Office Essentials', 'price' => '₹1,599', 'color' => 'Stone', 'sizes' => '30 32 34 36 38', 'image' => 'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?auto=format&fit=crop&w=900&q=80', 'url' => 'formals.php'],
    ['name' => 'Heritage Flannel Check Shirt', 'category' => 'Vintage', 'collection' => 'Checks', 'price' => '₹1,099', 'color' => 'Navy / Rust', 'sizes' => 'S M L XL XXL', 'image' => 'https://images.unsplash.com/photo-1589310243389-96a5483213a8?auto=format&fit=crop&w=900&q=80', 'url' => 'vintage.php'],
    ['name' => 'Pleated Formal Vintage Pants', 'category' => 'Vintage', 'collection' => 'Formal Vintage', 'price' => '₹1,899', 'color' => 'Charcoal', 'sizes' => '30 32 34 36', 'image' => 'assets/formal-pants.jpg', 'url' => 'vintage.php'],
    ['name' => 'Faded Oxford Button Shirt', 'category' => 'Vintage', 'collection' => 'Vintage Shirts', 'price' => '₹999', 'color' => 'Off White', 'sizes' => 'S M L XL', 'image' => 'https://images.unsplash.com/photo-1512436991641-6745cdb1723f?auto=format&fit=crop&w=900&q=80', 'url' => 'vintage.php'],
    ['name' => 'Wide Skate Denim Pants', 'category' => 'Vintage', 'collection' => 'Vintage Pants', 'price' => '₹1,599', 'color' => 'Black Wash', 'sizes' => '28 30 32 34 36', 'image' => 'https://images.unsplash.com/photo-1555689502-c4b22d76c56f?auto=format&fit=crop&w=900&q=80', 'url' => 'vintage.php'],
    ['name' => 'Indigo Utility Denim Shirt', 'category' => 'Vintage', 'collection' => 'Workwear', 'price' => '₹1,599', 'color' => 'Indigo', 'sizes' => 'S M L XL', 'image' => 'https://images.unsplash.com/photo-1578932750294-f5075e85f44a?auto=format&fit=crop&w=900&q=80', 'url' => 'vintage.php'],
    ['name' => 'Coffee Brown Tailored Pants', 'category' => 'Vintage', 'collection' => 'Formal Vintage', 'price' => '₹1,799', 'color' => 'Coffee', 'sizes' => '30 32 34 36 38', 'image' => 'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?auto=format&fit=crop&w=900&q=80', 'url' => 'vintage.php'],
    ['name' => 'Stone Embellished Party Shirt', 'category' => 'Vintage', 'collection' => 'Vintage Shirts', 'price' => '₹1,999', 'color' => 'Light Blue', 'sizes' => 'M L XL XXL', 'image' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=900&q=80', 'url' => 'vintage.php'],
    ['name' => 'Monsoon Printed Shirt', 'category' => 'Vintage', 'collection' => 'Printed', 'price' => '₹1,299', 'color' => 'Navy', 'sizes' => 'S M L XL XXL', 'image' => 'https://images.unsplash.com/photo-1523398002811-999ca8dec234?auto=format&fit=crop&w=900&q=80', 'url' => 'vintage.php'],
    ['name' => 'Ice Wash Baggy Jeans', 'category' => 'Vintage', 'collection' => 'Denim', 'price' => '₹1,899', 'color' => 'Ice Blue', 'sizes' => '28 30 32 34 36', 'image' => 'https://images.unsplash.com/photo-1555689502-c4b22d76c56f?auto=format&fit=crop&w=900&q=80', 'url' => 'vintage.php'],
];
$products = catalog_append_all_database_products($products);

$results = [];
if ($query !== '') {
    $terms = preg_split('/\s+/', strtolower($query));
    foreach ($products as $product) {
        $haystack = strtolower(implode(' ', [$product['name'], $product['category'], $product['collection'], $product['color'], $product['sizes']]));
        $matched = true;
        foreach ($terms as $term) {
            if ($term !== '' && strpos($haystack, $term) === false) {
                $matched = false;
                break;
            }
        }
        if ($matched) {
            $results[] = $product;
        }
    }
}

function h($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>NEWAVE | Search</title>
    <style>
        :root { --bg:#080a0f; --accent:#d4b68d; --accent-soft:#e9d7be; --text:#f8f2eb; --muted:rgba(248,242,235,0.68); --border:rgba(255,255,255,0.12); font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; }
        * { box-sizing:border-box; }
        body { margin:0; min-height:100vh; background:radial-gradient(circle at top left, rgba(212,182,141,0.12), transparent 28%), linear-gradient(180deg,#090b10 0%,#06080d 100%); color:var(--text); line-height:1.5; }
        img { display:block; width:100%; height:100%; object-fit:cover; }
        a { color:inherit; text-decoration:none; }
        button, input { font:inherit; }
        .container { width:min(1180px, calc(100% - 2rem)); margin:0 auto; }
        header { position:sticky; top:0; z-index:20; backdrop-filter:blur(20px); background:rgba(8,10,15,0.78); border-bottom:1px solid rgba(255,255,255,0.08); }
        .nav { display:flex; align-items:center; justify-content:space-between; gap:1rem; padding:1rem 0; }
        .brand { font-size:1rem; letter-spacing:0.35em; font-weight:700; text-transform:uppercase; }
        .nav-links { display:flex; align-items:center; gap:1.4rem; color:var(--muted); font-size:0.95rem; }
        .nav-links a:hover, .nav-links .active { color:var(--text); }
        .nav-actions { display:flex; align-items:center; gap:0.85rem; }
        .icon-button { position:relative; width:40px; height:40px; border-radius:50%; border:1px solid var(--border); display:inline-flex; align-items:center; justify-content:center; color:var(--accent-soft); background:linear-gradient(145deg, rgba(255,255,255,0.12), rgba(255,255,255,0.04)); box-shadow:inset 0 1px 0 rgba(255,255,255,0.12), 0 12px 26px rgba(0,0,0,0.2); cursor:pointer; transition:transform 0.2s ease, background 0.2s ease, border-color 0.2s ease, color 0.2s ease; }
        .icon-button:hover { transform:translateY(-1px); border-color:rgba(212,182,141,0.48); background:rgba(212,182,141,0.14); color:var(--text); }
        .nav-icon { width:18px; height:18px; fill:none; stroke:currentColor; stroke-width:2; stroke-linecap:round; stroke-linejoin:round; }
        .cart-badge { position:absolute; top:-7px; right:-7px; min-width:20px; height:20px; padding:0 6px; border:2px solid #080a0f; border-radius:999px; display:inline-flex; align-items:center; justify-content:center; background:var(--accent); color:#080a0f; font-size:0.72rem; font-weight:900; box-shadow:0 6px 16px rgba(212,182,141,0.3); }
        .search-form { width:260px; height:40px; border:1px solid rgba(212,182,141,0.34); border-radius:999px; display:flex; align-items:center; background:linear-gradient(145deg, rgba(255,255,255,0.1), rgba(255,255,255,0.04)); overflow:hidden; box-shadow:inset 0 1px 0 rgba(255,255,255,0.1), 0 12px 26px rgba(0,0,0,0.18); }
        .search-form .icon-button { border:0; background:transparent; box-shadow:none; flex:0 0 40px; }
        .search-input { width:100%; min-width:0; border:0; outline:0; color:var(--text); background:transparent; padding:0 0.9rem 0 0; }
        .search-input::placeholder { color:var(--muted); }
        .sign-in { padding:0.75rem 1.25rem; border:1px solid var(--border); border-radius:999px; background:rgba(255,255,255,0.06); color:var(--text); font-weight:600; cursor:pointer; }
        .search-hero { padding:4rem 0 2rem; display:grid; gap:1rem; }
        .eyebrow { text-transform:uppercase; letter-spacing:0.3em; color:var(--accent-soft); font-size:0.78rem; margin:0; }
        h1 { margin:0; font-size:clamp(2.8rem,5vw,4.6rem); line-height:0.95; letter-spacing:-0.03em; }
        .search-hero p { margin:0; color:var(--muted); max-width:640px; }
        .large-search { display:flex; align-items:center; gap:0.75rem; width:min(680px,100%); margin-top:1rem; }
        .large-search input { flex:1; min-width:0; border:1px solid var(--border); border-radius:999px; padding:1rem 1.2rem; color:var(--text); background:rgba(255,255,255,0.06); outline:0; }
        .large-search button { border:0; border-radius:999px; padding:1rem 1.35rem; background:var(--accent); color:#080a0f; font-weight:800; cursor:pointer; }
        .toolbar { display:flex; align-items:center; justify-content:space-between; gap:1rem; margin:2rem 0 1.25rem; flex-wrap:wrap; color:var(--muted); }
        .product-grid { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:1.1rem; padding-bottom:4rem; }
        .product-card { border:1px solid var(--border); border-radius:1.3rem; overflow:hidden; background:rgba(255,255,255,0.04); transition:transform 0.22s ease,border-color 0.22s ease,background 0.22s ease; }
        .product-card:hover { transform:translateY(-4px); border-color:rgba(212,182,141,0.4); background:rgba(255,255,255,0.07); }
        .product-image { aspect-ratio:4/5; background:rgba(255,255,255,0.06); }
        .product-info { padding:1rem; display:grid; gap:0.5rem; }
        .product-meta { display:flex; justify-content:space-between; gap:0.75rem; color:var(--accent-soft); font-size:0.78rem; letter-spacing:0.16em; text-transform:uppercase; }
        .product-info h3 { margin:0; font-size:1rem; line-height:1.25; }
        .details { display:grid; gap:0.25rem; color:var(--muted); font-size:0.9rem; }
        .price-row { display:flex; align-items:center; justify-content:space-between; gap:1rem; padding-top:0.35rem; }
        .price { color:#f3e4cc; font-weight:800; font-size:1.05rem; }
        .view { border:1px solid rgba(212,182,141,0.42); border-radius:999px; padding:0.5rem 0.8rem; background:rgba(212,182,141,0.12); color:var(--accent-soft); font-weight:800; }
        .empty { border:1px solid var(--border); border-radius:1.3rem; background:rgba(255,255,255,0.04); padding:2rem; color:var(--muted); margin-bottom:4rem; }
        @media (max-width:980px) { .product-grid{grid-template-columns:repeat(2,minmax(0,1fr));} .nav{flex-wrap:wrap;} }
        @media (max-width:680px) { .container{width:calc(100% - 1.25rem);} .nav{flex-direction:column; align-items:stretch; gap:0.8rem;} .nav-links{gap:0.75rem; flex-wrap:wrap;} .nav-actions{justify-content:space-between; flex-wrap:wrap;} .search-form{width:100%;} .product-grid{grid-template-columns:1fr;} .large-search{flex-direction:column; align-items:stretch;} }
    </style>
</head>
<body>
    <header>
        <div class="container nav">
            <a class="brand" href="index.php">NEWAVE</a>
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="shirts.php">Shirts</a>
                <a href="pants.php">Pants</a>
                <a href="vintage.php">Vintage</a>
                <a href="tshirts.php">T-Shirts</a>
                <a href="formals.php">Formals</a>
            </div>
            <div class="nav-actions">
                <form class="search-form is-open" action="search.php" method="get">
                    <button class="icon-button" type="submit" aria-label="Search"><svg class="nav-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m16.5 16.5 4 4"></path></svg></button>
                    <input class="search-input" type="search" name="q" value="<?php echo h($query); ?>" placeholder="Search dress" />
                </form>
                <a class="icon-button" href="cart.php" aria-label="Cart"><svg class="nav-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 8h12l-1 12H7L6 8Z"></path><path d="M9 8a3 3 0 0 1 6 0"></path></svg><?php if ($cartCount > 0): ?><span class="cart-badge"><?php echo $cartCount; ?></span><?php endif; ?></a>
                <?php if ($authUser): ?>
                    <?php render_account_menu($authUser, basename($_SERVER['PHP_SELF']) . (!empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '')); ?>
                <?php else: ?>
                    <button class="sign-in auth-trigger" type="button" data-auth-open>Sign In</button>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="container">
        <section class="search-hero">
            <p class="eyebrow">Search NEWAVE catalog</p>
            <h1>Find a particular dress.</h1>
            <p>Search by product name, category, collection, color, or size. Try “black shirt”, “cargo”, “polo”, “formal”, “linen”, or “vintage pants”.</p>
            <form class="large-search" action="search.php" method="get">
                <input type="search" name="q" value="<?php echo h($query); ?>" placeholder="Search shirts, pants, T-shirts, formals..." autofocus />
                <button type="submit">Search</button>
            </form>
        </section>

        <?php if ($query === ''): ?>
            <div class="empty">Start typing to search across shirts, pants, vintage, T-shirts, and formals.</div>
        <?php elseif (!$results): ?>
            <div class="toolbar"><strong>No result for “<?php echo h($query); ?>”</strong></div>
            <div class="empty">That item is not in the current NEWAVE catalog yet. Try a broader search like “shirt”, “black”, “denim”, or “formal”.</div>
        <?php else: ?>
            <div class="toolbar">
                <strong><?php echo count($results); ?> result<?php echo count($results) === 1 ? '' : 's'; ?> for “<?php echo h($query); ?>”</strong>
            </div>
            <div class="product-grid">
                <?php foreach ($results as $product): ?>
                    <article class="product-card">
                        <div class="product-image"><img src="<?php echo h($product['image']); ?>" alt="<?php echo h($product['name']); ?>" /></div>
                        <div class="product-info">
                            <div class="product-meta"><span><?php echo h($product['category']); ?></span><span><?php echo h($product['collection']); ?></span></div>
                            <h3><?php echo h($product['name']); ?></h3>
                            <div class="details">
                                <span>Color: <?php echo h($product['color']); ?></span>
                                <span>Sizes: <?php echo h($product['sizes']); ?></span>
                            </div>
                            <div class="price-row">
                                <span class="price"><?php echo h($product['price']); ?></span>
                                <form action="add_to_cart.php" method="post">
                                    <input type="hidden" name="name" value="<?php echo h($product['name']); ?>" />
                                    <input type="hidden" name="category" value="<?php echo h($product['category']); ?>" />
                                    <input type="hidden" name="collection" value="<?php echo h($product['collection']); ?>" />
                                    <input type="hidden" name="price" value="<?php echo h($product['price']); ?>" />
                                    <input type="hidden" name="color" value="<?php echo h($product['color']); ?>" />
                                    <input type="hidden" name="sizes" value="<?php echo h($product['sizes']); ?>" />
                                    <input type="hidden" name="image" value="<?php echo h($product['image']); ?>" />
                                    <input type="hidden" name="product_id" value="<?php echo (int)($product['product_id'] ?? 0); ?>" />
                                    <input type="hidden" name="url" value="<?php echo h($product['url']); ?>" />
                                    <input type="hidden" name="redirect" value="search.php?q=<?php echo h(urlencode($query)); ?>" />
                                    <button class="view" type="submit">Add</button>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
    <?php include 'auth_modal.php'; ?>
</body>
</html>
