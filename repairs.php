<?php
require './includes/header.inc.php';

require_once __DIR__ . '/includes/dbh.inc.php';

require_once __DIR__ . '/includes/functions.inc.php';

require './includes/repairs.inc.php';
?>

    <div class="page-wrapper">
        <?php require './includes/sidebar.inc.php'; ?>

        <main>
            <div class="products-container">
                <h1>Поправки</h1>

                <!-- SUCCESS -->
                <?php if ($message !== ''): ?>
                    <p class="flash"><?php echo htmlspecialchars($message); ?></p>
                <?php endif; ?>

                <!-- ERROR -->
                <?php if ($error !== ''): ?>
                    <p class="flash err"><?php echo htmlspecialchars($error); ?></p>
                <?php endif; ?>

                <?php if (isset($_SESSION['user_id']) && isCustomer($conn, $_SESSION['user_id'])): ?>

                    <!-- ===================================================== -->
                    <!-- 1. Registracija na instument za popravka        -->
                    <!-- ===================================================== -->
                    <section class="admin-section">
                        <h2>Регистрирај инструмент за поправка</h2>

                        <form method="POST" action="./includes/repairs.inc.php" class="admin-form">
                            <input type="hidden" name="action" value="add_instrument">

                            <label>Име на инструмент:
                                <input type="text" name="inst_name" placeholder="пр. Мојата гитара" required>
                            </label>
                            <label>Бренд:
                                <input type="text" name="brand" placeholder="пр. Yamaha" required>
                            </label>
                            <label>Модел:
                                <input type="text" name="model" placeholder="пр. F310">
                            </label>
                            <label>Сериски број:
                                <input type="text" name="serial_number" placeholder="пр. SER-12345">
                            </label>
                            <label>Тип на инструмент:
                                <input type="text" name="instrument_type" placeholder="пр. Акустична гитара" required>
                            </label>

                            <button type="submit">Додај инструмент</button>
                        </form>
                    </section>

                    <!-- ===================================================== -->
                    <!-- 2. Podnesuvanje na baranje za popravka         -->
                    <!-- ===================================================== -->
                    <section class="admin-section">
                        <h2>Поднеси барање за поправка</h2>

                        <?php if (empty($myInstruments)): ?>
                            <p>Прво регистрирајте инструмент погоре за да поднесете барање.</p>
                        <?php else: ?>
                            <form method="POST" action="./includes/repairs.inc.php" class="admin-form">
                                <input type="hidden" name="action" value="create_request">

                                <label>Инструмент:

                                    <select name="instrument_id" required>
                                        <option value="">-- Избери инструмент --</option>

                                        <?php foreach ($myInstruments as $inst): ?>
                                            <?php
                                            $modelText = '';

                                            if ($inst['model'] !== null && $inst['model'] !== '') {

                                                $modelText = ' ' . $inst['model'];

                                            }
                                            ?>
                                            <option value="<?php echo $inst['instrument_id']; ?>">
                                                <?php echo htmlspecialchars($inst['name'] . ' (' . $inst['brand'] . $modelText . ')'); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </label>

                                <label>Опиши го проблемот:
                                    <input type="text" name="issue_description" placeholder="Опишете го проблемот..." required>
                                </label>

                                <button type="submit">Поднеси барање</button>
                            </form>
                        <?php endif; ?>
                    </section>

                <?php endif; ?>

                <!-- ===================================================== -->
                <!-- 3. Tabela so baranja za popravka                     -->
                <!-- ===================================================== -->
                <section class="admin-section">
                    <h2>Барања за поправка</h2>

                    <?php if (empty($repairRequests)): ?>
                        <p>Нема барања за поправка.</p>
                    <?php else: ?>
                        <table>
                            <thead>
                            <tr>
                                <th>ID</th>
                                <th>Инструмент</th>
                                <th>Опис на проблем</th>
                                <th>Статус</th>
                                <th>Техничар</th>
                                <th>Датум на поднесување</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($repairRequests as $req): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($req['request_id']); ?></td>
                                    <td><?php echo htmlspecialchars($req['instrument_name']); ?></td>
                                    <td><?php echo htmlspecialchars($req['issue_description']); ?></td>
                                    <td><?php echo htmlspecialchars($req['status']); ?></td>
                                    <td>
                                        <?php if ($req['technician_name'] !== ''): ?>
                                            <?php echo htmlspecialchars($req['technician_name']); ?>
                                        <?php else: ?>
                                            <em>Не е доделен</em>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($req['submission_date']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </section>
            </div>
        </main>
    </div>

<?php require './includes/footer.inc.php'; ?>