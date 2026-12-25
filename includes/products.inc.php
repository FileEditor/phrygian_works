<?php
// Inicijalizacija na filteri: search prazen, category i brand na 0, gi prikazuva site proizvodi
$search = '';
$categoryId = 0;
$brandId = 0;

// Zem gi parametrite od GET baranjeto i iscisti gi(trim i cast to int)
if (isset($_GET['search']))   $search = trim($_GET['search']);
if (isset($_GET['category'])) $categoryId = (int)$_GET['category'];
if (isset($_GET['brand']))    $brandId = (int)$_GET['brand'];

// Zemii gi site kategorii i brendovi za dropdown formata da se prikazat
$categories = $conn->query("SELECT category_id, name FROM categories ORDER BY name")->fetchAll();
$brands = $conn->query("SELECT brand_id, name FROM brands ORDER BY name")->fetchAll();

// Osnoven SQL query: select od products spoj (join) so brand name
$sql = "
    SELECT p.prod_id, p.name, p.price, p.quantity, b.name AS brand_name
    FROM products p
    JOIN brands b ON b.brand_id = p.brand_id
    WHERE 1 = 1
";
$params = array();

// Ako ima vnesen search, bara po ime ili SKU (?/praasalnikot e placeholder, ? moze da e ime na proizovd ili SKU
if ($search !== '') {
    $sql .= " AND (p.name ILIKE ? OR p.sku ILIKE ?)";
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
}

// Ako e izbrana kategorija, proveri preku taabelat productcategories
if ($categoryId > 0) {
    $sql .= " AND EXISTS (
        SELECT 1 FROM productcategories pc
        WHERE pc.prod_id = p.prod_id AND pc.category_id = ?
    )";
    $params[] = $categoryId;
}

// Ako e izbran brend, filtriraj po brand_id
if ($brandId > 0) {
    $sql .= " AND p.brand_id = ?";
    $params[] = $brandId;
}

// Podredi gi produktite po ime
$sql .= " ORDER BY p.name";

// Podgotvi i izvrsi go queryto so parametrite, pa fetch  site rezultati
$stmt = $conn->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>