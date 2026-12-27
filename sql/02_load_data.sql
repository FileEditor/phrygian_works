SET search_path TO project;

BEGIN;


TRUNCATE TABLE
    users,
    customers,
    employees,
    technicians,
    instructors,
    administrators,
    brands,
    categories,
    suppliers,
    products,
    productcategories,
    supplies,
    orders,
    payments,
    orderitems,
    courses,
    lessons,
    bookings,
    teaches,
    customerinstruments,
    repairrequests,
    repairservices,
    spareparts,
    repairrequestservices,
    repairrequestparts
RESTART IDENTITY;



-- USERS

INSERT INTO users
(user_id, first_name, last_name, email, phone_num, password_hash)
VALUES
    (1, 'Marko', 'Petrovski', 'marko@example.com', '070123456', 'demo_hash_1'),
    (2, 'Ana', 'Stojanovska', 'ana@example.com', '071234567', 'demo_hash_2'),
    (3, 'Stefan', 'Nikolovski', 'stefan@example.com', '072345678', 'demo_hash_3'),
    (4, 'Elena', 'Trajkovska', 'elena@example.com', '075456789', 'demo_hash_4'),
    (5, 'David', 'Mitrevski', 'david@example.com', '076567890', 'demo_hash_5'),
    (6, 'Martin', 'Ristovski', 'martin@example.com', '077678901', 'demo_hash_6'),
    (7, 'Daniel', 'Kostovski', 'daniel@example.com', '078789012', 'demo_hash_7'),
    (8, 'Sara', 'Angelovska', 'sara@example.com', '070890123', 'demo_hash_8'),
    (9, 'Aleksandar', 'Popovski', 'aleksandar@example.com', '071901234', 'demo_hash_9'),
    (10, 'Nikola', 'Dimitrov', 'nikola@example.com', '072012345', 'demo_hash_10')
    ON CONFLICT (user_id) DO NOTHING;


-- CUSTOMERS

INSERT INTO customers
(user_id, address, registration_day)
VALUES
    (1, 'Aerodrom, Skopje', '2025-01-15'),
    (2, 'Karposh, Skopje', '2025-03-20'),
    (3, 'Centar, Skopje', '2025-06-12'),
    (4, 'Kisela Voda, Skopje', '2026-02-10'),
    (10, 'Gjorche Petrov, Skopje', '2026-04-05');


-- EMPLOYEES

INSERT INTO employees
(user_id, hire_date, salary)
VALUES
    (5, '2022-03-01', 42000),
    (6, '2023-05-15', 38000),
    (7, '2021-09-01', 48000),
    (8, '2024-02-01', 40000),
    (9, '2020-01-10', 60000),
    (10, '2025-06-01', 32000);


-- TECHNICIANS

INSERT INTO technicians
(user_id, specialization, years_of_experience)
VALUES
    (5, 'Guitar repair and maintenance', 8),
    (6, 'Electronic instruments and amplifiers', 5);


-- INSTRUCTORS

INSERT INTO instructors
(user_id, specialization, years_of_experience, biography)
VALUES
    (7, 'Electric and acoustic guitar', 12,
     'Experienced guitarist specializing in rock, blues and music theory.'),
    (8, 'Piano and keyboards', 7,
     'Piano instructor specializing in classical and contemporary music.');


-- ADMINISTRATORS

INSERT INTO administrators
(user_id, access_level)
VALUES
    (9, 'FULL_ACCESS');



-- BRANDS

INSERT INTO brands
(brand_id, name, country, website)
VALUES
    (1, 'Fender', 'USA', 'https://www.fender.com'),
    (2, 'Yamaha', 'Japan', 'https://www.yamaha.com'),
    (3, 'Ibanez', 'Japan', 'https://www.ibanez.com'),
    (4, 'Marshall', 'United Kingdom', 'https://www.marshall.com'),
    (5, 'Casio', 'Japan', 'https://www.casio.com'),
    (6, 'D''Addario', 'USA', 'https://www.daddario.com');


-- CATEGORIES

INSERT INTO categories
(category_id, name, description, parent_category_id)
VALUES
    (1, 'Guitars', 'All types of guitars', NULL),
    (2, 'Amplifiers', 'Instrument amplifiers', NULL),
    (3, 'Keyboards', 'Digital pianos and keyboards', NULL),
    (4, 'Accessories', 'Musical instrument accessories', NULL);

INSERT INTO categories
(category_id, name, description, parent_category_id)
VALUES
    (5, 'Electric Guitars', 'Solid-body electric guitars', 1),
    (6, 'Acoustic Guitars', 'Steel-string acoustic guitars', 1),
    (7, 'Strings', 'Replacement instrument strings', 4);


-- SUPPLIERS

INSERT INTO suppliers
(supplier_id, name, address, email, phone_num)
VALUES
    (1, 'Balkan Music Distribution', 'Skopje, North Macedonia',
     'sales@balkanmusic.example', '+38970111222'),
    (2, 'European Instrument Supply', 'Berlin, Germany',
     'sales@euroinstrument.example', '+4930111222'),
    (3, 'Sound Distribution', 'Sofia, Bulgaria',
     'contact@sounddistribution.example', '+35988111222'),
    (4, 'Global Music Accessories', 'Vienna, Austria',
     'orders@globalmusic.example', '+431111222');


-- PRODUCTS

INSERT INTO products
(prod_id, name, description, sku, price, quantity,
 img_url, warranty_period, brand_id)
VALUES
    (1, 'Yamaha Pacifica 112V',
     'Versatile electric guitar for beginners and intermediate players.',
     'YAM-PAC112V', 21000, 12, NULL, 24, 2),

    (2, 'Fender Player Stratocaster',
     'Electric guitar with classic Stratocaster tone.',
     'FEN-PLAYER-STRAT', 48000, 5, NULL, 24, 1),

    (3, 'Yamaha F310',
     'Steel-string acoustic guitar suitable for beginners.',
     'YAM-F310', 15000, 15, NULL, 24, 2),

    (4, 'Marshall MG15',
     'Compact guitar practice amplifier.',
     'MAR-MG15', 9000, 8, NULL, 24, 4),

    (5, 'Casio CDP-S110',
     'Digital piano suitable for students and home practice.',
     'CAS-CDPS110', 29000, 4, NULL, 24, 5),

    (6, 'D''Addario EXL110',
     'Electric guitar replacement string set.',
     'DAD-EXL110', 650, 80, NULL, 0, 6),

    (7, 'Ibanez AW54',
     'Acoustic guitar with a warm tone.',
     'IBA-AW54', 18000, 7, NULL, 24, 3),

    (8, 'Fender Champion 20',
     'Compact guitar amplifier for home practice.',
     'FEN-CHAMP20', 11500, 0, NULL, 24, 1);


-- PRODUCTCATEGORIES

INSERT INTO productcategories
(prod_id, category_id)
VALUES
    (1, 1),
    (1, 5),
    (2, 1),
    (2, 5),
    (3, 1),
    (3, 6),
    (4, 2),
    (5, 3),
    (6, 4),
    (6, 7),
    (7, 1),
    (7, 6),
    (8, 2);


-- SUPPLIES

INSERT INTO supplies
(supplier_id, prod_id, supply_price, delivery_time)
VALUES
    (1, 1, 16000, 5),
    (1, 3, 11000, 5),
    (1, 5, 23000, 7),
    (2, 2, 38000, 14),
    (2, 7, 14000, 12),
    (2, 8, 8500, 14),
    (3, 4, 6500, 7),
    (3, 1, 15500, 10),
    (4, 6, 400, 5),
    (4, 8, 8800, 8);




-- ORDERS

INSERT INTO orders
(order_id, order_date, status, delivery_address,
 customer_id, employee_id)
VALUES
    (1, '2026-11-15', 'COMPLETED', 'Aerodrom, Skopje', 1, 10),
    (2, '2026-11-20', 'COMPLETED', 'Karposh, Skopje', 2, 10),
    (3, '2026-12-07', 'SHIPPED', 'Centar, Skopje', 3, 10),
    (4, '2026-12-09', 'PENDING', 'Kisela Voda, Skopje', 4, NULL),
    (5, '2026-12-01', 'CANCELLED', 'Aerodrom, Skopje', 1, 10),
    (6, '2026-11-25', 'COMPLETED', 'Gjorche Petrov, Skopje', 10, 9);


-- ORDERITEMS

INSERT INTO orderitems
(order_id, prod_id, quantity, unit_price)
VALUES
    (1, 1, 1, 21000),
    (1, 6, 2, 650),
    (2, 5, 1, 29000),
    (3, 4, 1, 9000),
    (3, 6, 1, 650),
    (4, 2, 1, 48000),
    (5, 3, 1, 15000),
    (6, 7, 1, 18000),
    (6, 8, 1, 11500);


-- PAYMENTS

INSERT INTO payments
(payment_id, amount, payment_date, status,
 payment_method, order_id)
VALUES
    (1, 22300, '2026-11-15', 'COMPLETED', 'CARD', 1),
    (2, 29000, '2026-11-20', 'COMPLETED', 'CARD', 2),
    (3, 9650, '2026-12-07', 'COMPLETED', 'CARD', 3),
    (4, 48000, NULL, 'PENDING', 'CASH', 4),
    (5, 15000, NULL, 'FAILED', 'CARD', 5),
    (6, 15000, '2026-11-25', 'COMPLETED', 'CASH', 6),
    (7, 14500, '2026-11-26', 'COMPLETED', 'CARD', 6);




-- COURSES

INSERT INTO courses
(course_id, name, instrument_type, difficulty_level,
 description, price)
VALUES
    (1, 'Introduction to Guitar', 'Guitar', 'BEGINNER',
     'Basic chords, rhythm and guitar techniques.', 1000),

    (2, 'Electric Guitar Techniques', 'Electric Guitar', 'INTERMEDIATE',
     'Scales, improvisation, bending and solo techniques.', 1500),

    (3, 'Piano Fundamentals', 'Piano', 'BEGINNER',
     'Introduction to piano, notation and basic melodies.', 1200),

    (4, 'Advanced Piano Performance', 'Piano', 'ADVANCED',
     'Advanced interpretation and performance techniques.', 2000);


-- TEACHES

INSERT INTO teaches
(instructor_id, course_id)
VALUES
    (7, 1),
    (7, 2),
    (8, 3),
    (8, 4);


-- LESSONS

INSERT INTO lessons
(lesson_id, start_time, end_time, location,
 status, capacity, course_id, instructor_id)
VALUES
    (1, '2026-12-04 14:00:00', '2026-12-04 15:00:00',
     'Studio A', 'COMPLETED', 8, 1, 7),

    (2, '2026-12-05 16:00:00', '2026-12-05 17:00:00',
     'Studio B', 'COMPLETED', 5, 3, 8),

    (3, '2026-12-15 14:00:00', '2026-12-15 15:00:00',
     'Studio A', 'SCHEDULED', 8, 1, 7),

    (4, '2026-12-16 16:00:00', '2026-12-16 17:30:00',
     'Studio A', 'SCHEDULED', 6, 2, 7),

    (5, '2026-12-17 15:00:00', '2026-12-17 16:00:00',
     'Studio B', 'SCHEDULED', 5, 3, 8),

    (6, '2026-12-18 17:00:00', '2026-12-18 18:30:00',
     'Studio B', 'CANCELLED', 3, 4, 8);


-- BOOKINGS

INSERT INTO bookings
(booking_id, booking_date, status, agreed_price,
 customer_id, lesson_id)
VALUES
    (1, '2026-12-01', 'COMPLETED', 1000, 1, 1),
    (2, '2026-12-02', 'COMPLETED', 1200, 2, 2),
    (3, '2026-12-06', 'CONFIRMED', 1000, 1, 3),
    (4, '2026-12-06', 'CONFIRMED', 1000, 3, 3),
    (5, '2026-12-07', 'PENDING', 1500, 10, 4),
    (6, '2026-12-08', 'CONFIRMED', 1200, 2, 5),
    (7, '2026-12-09', 'PENDING', 1200, 4, 5),
    (8, '2026-12-05', 'CANCELLED', 2000, 2, 6);



-- CUSTOMERINSTRUMENTS

INSERT INTO customerinstruments
(instrument_id, name, brand, model,
 serial_number, instrument_type, customer_id)
VALUES
    (1, 'Marko''s Electric Guitar', 'Yamaha', 'Pacifica 112V',
     'DEMO-YAM-001', 'Electric Guitar', 1),

    (2, 'Ana''s Digital Piano', 'Casio', 'CDP-S110',
     'DEMO-CAS-002', 'Digital Piano', 2),

    (3, 'Stefan''s Acoustic Guitar', 'Ibanez', 'AW54',
     'DEMO-IBA-003', 'Acoustic Guitar', 3),

    (4, 'Elena''s Electric Guitar', 'Gibson', 'Les Paul Studio',
     NULL, 'Electric Guitar', 4),

    (5, 'Nikola''s Amplifier', 'Fender', 'Champion 20',
     'DEMO-FEN-005', 'Amplifier', 10);


-- REPAIRREQUESTS

INSERT INTO repairrequests
(request_id, issue_description, submission_date, status,
 estimated_cost, completion_date, final_cost,
 instrument_id, technician_id)
VALUES
    (1, 'High string action and worn-out strings.',
     '2026-11-20', 'COMPLETED',
     2500, '2026-11-23', 2450, 1, 5),

    (2, 'Intermittent audio output and damaged internal wiring.',
     '2026-11-24', 'COMPLETED',
     3500, '2026-11-29', 3050, 2, 6),

    (3, 'Damaged tuning machine.',
     '2026-12-06', 'IN_PROGRESS',
     1800, NULL, NULL, 3, 5),

    (4, 'Buzzing noise when playing certain notes.',
     '2026-12-09', 'PENDING',
     NULL, NULL, NULL, 4, NULL),

    (5, 'Amplifier produces unwanted background noise.',
     '2026-12-08', 'DIAGNOSING',
     NULL, NULL, NULL, 5, 6),

    (6, 'Request for cosmetic maintenance.',
     '2026-12-01', 'CANCELLED',
     NULL, NULL, NULL, 1, NULL);


-- REPAIRSERVICES

INSERT INTO repairservices
(service_id, name, description, base_price)
VALUES
    (1, 'Complete Guitar Setup',
     'Adjustment of action, neck relief and intonation.', 1500),

    (2, 'String Replacement',
     'Removal and installation of instrument strings.', 300),

    (3, 'Electronics Repair',
     'Diagnosis and repair of electronic components.', 2500),

    (4, 'Tuning Machine Replacement',
     'Replacement and adjustment of damaged tuning machines.', 1200),

    (5, 'Fret Polishing',
     'Cleaning and polishing of guitar frets.', 1000);


-- SPAREPARTS

INSERT INTO spareparts
(part_id, name, description, stock_quantity, unit_price)
VALUES
    (1, 'Electric Guitar String Set',
     'Replacement set of six strings.', 30, 650),

    (2, 'Audio Output Jack',
     'Replacement audio connector.', 15, 250),

    (3, 'Internal Audio Cable',
     'Replacement internal wiring component.', 25, 150),

    (4, 'Guitar Tuning Machine',
     'Replacement tuning machine for acoustic guitars.', 10, 600),

    (5, 'Guitar Potentiometer',
     'Replacement volume or tone control component.', 12, 450);


-- REPAIRREQUESTSERVICES

INSERT INTO repairrequestservices
(request_id, service_id, technician_notes, agreed_price)
VALUES
    (1, 1, 'Adjusted neck relief, action and intonation.', 1500),
    (1, 2, 'Installed a new set of strings.', 300),
    (2, 3, 'Replaced damaged connector and internal cables.', 2500),
    (3, 4, 'Replacement tuning machine selected.', 1200);


-- REPAIRREQUESTPARTS

INSERT INTO repairrequestparts
(request_id, part_id, quantity, unit_price)
VALUES
    (1, 1, 1, 650),
    (2, 2, 1, 250),
    (2, 3, 2, 150),
    (3, 4, 1, 600);


-- SYNCHRONIZE AUTOMATIC ID GENERATORS


SELECT setval(pg_get_serial_sequence('users', 'user_id'), MAX(user_id)) FROM users;

SELECT setval(pg_get_serial_sequence('brands', 'brand_id'), MAX(brand_id)) FROM brands;

SELECT setval(pg_get_serial_sequence('categories', 'category_id'), MAX(category_id)) FROM categories;

SELECT setval(pg_get_serial_sequence('suppliers', 'supplier_id'), MAX(supplier_id)) FROM suppliers;

SELECT setval(pg_get_serial_sequence('products', 'prod_id'), MAX(prod_id)) FROM products;

SELECT setval(pg_get_serial_sequence('orders', 'order_id'), MAX(order_id)) FROM orders;

SELECT setval(pg_get_serial_sequence('payments', 'payment_id'), MAX(payment_id)) FROM payments;

SELECT setval(pg_get_serial_sequence('courses', 'course_id'), MAX(course_id)) FROM courses;

SELECT setval(pg_get_serial_sequence('lessons', 'lesson_id'), MAX(lesson_id)) FROM lessons;

SELECT setval(pg_get_serial_sequence('bookings', 'booking_id'), MAX(booking_id)) FROM bookings;

SELECT setval(pg_get_serial_sequence('customerinstruments', 'instrument_id'), MAX(instrument_id)) FROM customerinstruments;

SELECT setval(pg_get_serial_sequence('repairrequests', 'request_id'), MAX(request_id)) FROM repairrequests;

SELECT setval(pg_get_serial_sequence('repairservices', 'service_id'), MAX(service_id)) FROM repairservices;

SELECT setval(pg_get_serial_sequence('spareparts', 'part_id'), MAX(part_id)) FROM spareparts;

COMMIT;