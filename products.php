<?php
// Vkluci go header-ot (nav bar, CSS), konekcijata so bazata i pomosnite funkcii
require './includes/header.inc.php';
require_once __DIR__ . '/includes/dbh.inc.php';
require_once __DIR__ . '/includes/functions.inc.php';

require './includes/products.inc.php';
// Init. search e prazen sto znaci category i brand se 0 (za pocetok display site produkti)
?>

    <div class="page-wrapper">
        <aside class="sidebar">
            <a href="/phrygian/index.php">Почетна</a>
            <a href="/phrygian/products.php">Производи</a>
            <a href="/phrygian/courses.php">Курсеви</a>
            <a href="/phrygian/repairs.php">Поправки</a>
        </aside>

        <main>
            <div class="products-container">
                <h1>Производи</h1>

                <!-- form, method get bidejki zemame podatoci(povikuvame) od databazata za da filtrirame spored kategorija, brend ili search -->
                <form method="GET" action="products.php" class="filter-box">
                    <!-- Prikazi gi site kategorii od bazata -->
                    <label>Категорија:
                        <select name="category">
                            <option value="0">Сите</option>

                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['category_id']; ?>" <?php if ($categoryId == $cat['category_id']) echo 'selected'; ?>>
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <!--Prikazi site proizvodi spored niven brend-->
                    <label>Бренд:
                        <select name="brand">
                            <option value="0">Сите</option>
                            <!-- Prikazi gi site brendovi od bazata -->
                            <?php foreach ($brands as $brand): ?>
                                <option value="<?php echo $brand['brand_id']; ?>" <?php if ($brandId == $brand['brand_id']) echo 'selected'; ?>>
                                    <?php echo htmlspecialchars($brand['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <!-- Input za search; ja zadrzuva vnesenata vrednost po filtriranje -->
                    <label>Барај:

                        <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>">
                    </label>

                    <button type="submit">Филтрирај</button>
                </form>

                <!-- Tabela za filtriranite produkti -->
                <table>
                    <thead>
                    <tr>
                        <th>Производ</th>
                        <th>Бренд</th>
                        <th>Цена</th>
                        <th>Залиха</th>
                    </tr>
                    </thead>
                    <tbody>
                    <!-- Pomini gi site produkti i prikazi gi vo redica -->
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td>
                                <!-- Link do stranicata za detalji na produktot -->
                                <a href="product.php?id=<?php echo $p['prod_id']; ?>">
                                    <?php echo htmlspecialchars($p['name']); ?>
                                </a>
                            </td>
                            <td><?php echo htmlspecialchars($p['brand_name']); ?></td>
                            <td><?php echo number_format($p['price'], 2); ?> ден.</td>
                            <td><?php echo htmlspecialchars($p['quantity']); ?></td>

                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

<?php require './includes/footer.inc.php'; ?>