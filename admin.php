<?php
// Vkluci go header.inc.php (navbar, CSS, session_start)v
require './includes/header.inc.php';

// Vkluci ja konekcijata so bazata ($conn)
require_once __DIR__ . '/includes/dbh.inc.php';

// Vkluci gi pomosnite funkcii (isAdmin, getUserRoles, itn.)
require_once __DIR__ . '/includes/functions.inc.php';

// Proveri dali korisnikot e najaven (dali postoi user_id vo sesija)
if (!isset($_SESSION['user_id'])) {
    header('Location: /phrygian/login.php');
    exit;
}

// Proveri dali najaveniot korisnik ima uloga administrator
if (!isAdmin($conn, $_SESSION['user_id'])) {
    header('Location: /phrygian/index.php');
    exit;
}

// Vcitaj ja logikata i podatocite za admin panelot
require './includes/admin.inc.php';
?>

    <div class="page-wrapper">
        <!-- Vkluci ja stranskata navigacija (sidebar) -->
        <?php require './includes/sidebar.inc.php'; ?>

        <main>
            <div class="admin-container">
                <!-- Glaven naslov na admin panelot -->
                <h1>Админ панел</h1>

                <!-- Prikazi poraka za uspeh ako postoi -->
                <?php if ($message !== ''): ?>
                    <p class="flash"><?php echo htmlspecialchars($message); ?></p>
                <?php endif; ?>

                <!-- Prikazi poraka za greska ako postoi -->
                <?php if ($error !== ''): ?>
                    <p class="flash err"><?php echo htmlspecialchars($error); ?></p>
                <?php endif; ?>

                <!-- ===================================================== -->
                <!-- P3: UC0010: Dodeluvanje na baranje za popravka na tehnicar -->
                <!-- ===================================================== -->
                <section class="admin-section">
                    <h2>Додели барање за поправка на техничар</h2>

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
                                <th>Тековен техничар</th>
                                <th>Додели на техничар</th>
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
                                            <em>Не е доделено</em>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <form method="POST" action="./includes/admin.inc.php" class="inline-form">
                                            <input type="hidden" name="action" value="assign_repair">
                                            <input type="hidden" name="request_id"
                                                   value="<?php echo $req['request_id']; ?>">

                                            <select name="technician_id" required>
                                                <option value="">-- Избери техничар --</option>
                                                <?php foreach ($technicians as $tech): ?>
                                                    <?php
                                                    $selected = '';
                                                    if ($req['technician_id'] == $tech['user_id']) {
                                                        $selected = 'selected';
                                                    }
                                                    ?>
                                                    <option value="<?php echo $tech['user_id']; ?>" <?php echo $selected; ?>>
                                                        <?php echo htmlspecialchars($tech['first_name'] . ' ' . $tech['last_name'] . ' (' . $tech['specialization'] . ')'); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>

                                            <button type="submit">Додели</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </section>

                <!-- ===================================================== -->
                <!-- UC0011: Dodeluvanje na ulogi na vraboteni             -->
                <!-- ===================================================== -->
                <section class="admin-section">
                    <h2>Доделување на улоги на вработени</h2>

                    <form method="POST" action="./includes/admin.inc.php" class="admin-form">
                        <input type="hidden" name="action" value="assign_roles">

                        <label>Корисник:
                            <select name="user_id" required>
                                <option value="">-- Избери корисник --</option>
                                <?php foreach ($allUsers as $u): ?>
                                    <?php
                                    $rolesText = implode(', ', getUserRoles($conn, $u['user_id']));
                                    if ($rolesText === '') {
                                        $rolesText = 'customer';
                                    }
                                    ?>
                                    <option value="<?php echo $u['user_id']; ?>">
                                        <?php echo htmlspecialchars($u['first_name'] . ' ' . $u['last_name'] . ' (' . $u['email'] . ') [' . $rolesText . ']'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </label>

                        <h3>Основни податоци за вработен</h3>
                        <label>Датум на вработување:
                            <input type="date" name="hire_date" required>
                        </label>
                        <label>Плата:
                            <input type="number" step="0.01" min="0" name="salary" placeholder="пр. 30000" required>
                        </label>

                        <h3>Улоги (штиклирај ги оние што треба да ги има)</h3>

                        <!-- Tehnicar -->
                        <label class="checkbox-label">
                            <input type="checkbox" name="role_technician" value="1"> Техничар
                        </label>
                        <label>Специјализација (за техничар):
                            <input type="text" name="tech_specialization" placeholder="пр. Гитара, Електроника">
                        </label>
                        <label>Години искуство (за техничар):
                            <input type="number" min="0" name="tech_years" placeholder="пр. 3">
                        </label>

                        <!-- Instruktor -->
                        <label class="checkbox-label">
                            <input type="checkbox" name="role_instructor" value="1"> Инструктор
                        </label>
                        <label>Специјализација (за инструктор):
                            <input type="text" name="inst_specialization" placeholder="пр. Пијано, Теорија">
                        </label>
                        <label>Години искуство (за инструктор):
                            <input type="number" min="0" name="inst_years" placeholder="пр. 5">
                        </label>
                        <label>Биографија (за инструктор):
                            <input type="text" name="biography" placeholder="Кратка биографија">
                        </label>

                        <!-- Administrator -->
                        <label class="checkbox-label">
                            <input type="checkbox" name="role_admin" value="1"> Администратор
                        </label>
                        <label>Ниво на пристап (за администратор):
                            <input type="text" name="access_level" placeholder="пр. FULL_ACCESS">
                        </label>

                        <button type="submit">Зачувај улоги</button>
                    </form>
                </section>

                <!-- ===================================================== -->
                <!-- P3: UC0011: Raspored na obvrski (casovi)              -->
                <!-- ===================================================== -->
                <section class="admin-section">
                    <h2>Распоред на обврски - доделување инструктор на час</h2>

                    <?php if (empty($lessons)): ?>
                        <p>Нема закажани часови.</p>
                    <?php else: ?>
                        <table>
                            <thead>
                            <tr>
                                <th>ID на час</th>
                                <th>Курс</th>
                                <th>Почеток</th>
                                <th>Локација</th>
                                <th>Статус</th>
                                <th>Инструктор</th>
                                <th>Додели инструктор</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($lessons as $les): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($les['lesson_id']); ?></td>
                                    <td><?php echo htmlspecialchars($les['course_name']); ?></td>
                                    <td><?php echo htmlspecialchars($les['start_time']); ?></td>
                                    <td><?php echo htmlspecialchars($les['location']); ?></td>
                                    <td><?php echo htmlspecialchars($les['status']); ?></td>

                                    <td>
                                        <?php if ($les['instructor_name'] !== ''): ?>
                                            <?php echo htmlspecialchars($les['instructor_name']); ?>
                                        <?php else: ?>
                                            <em>Не е доделен</em>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <form method="POST" action="./includes/admin.inc.php" class="inline-form">
                                            <input type="hidden" name="action" value="assign_lesson">
                                            <input type="hidden" name="lesson_id"
                                                   value="<?php echo $les['lesson_id']; ?>">

                                            <select name="instructor_id" required>
                                                <option value="">-- Избери инструктор --</option>
                                                <?php foreach ($instructors as $inst): ?>
                                                    <?php
                                                    $selected = '';
                                                    if ($les['instructor_id'] == $inst['user_id']) {
                                                        $selected = 'selected';
                                                    }
                                                    ?>
                                                    <option value="<?php echo $inst['user_id']; ?>" <?php echo $selected; ?>>
                                                        <?php echo htmlspecialchars($inst['first_name'] . ' ' . $inst['last_name'] . ' (' . $inst['specialization'] . ')'); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>

                                            <button type="submit">Додели</button>
                                        </form>
                                    </td>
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