# Required software:

* XAMPP (or any Apache + PHP 8.x + PostgreSQL stack)

* PostgreSQL (running locally on port 5432)

# Instructions:
### Step 1 - Clone repo:
``` 
git clone <repo-url>
cd phrygian 
```
Place project in:
```
/opt/lampp/htdocs/phrygian
```
### Step 2 - Start Apache and PostGreSQL:

```
sudo /opt/lampp/lampp start
```

### Step 3 - Create Database:

```
sudo /opt/lampp/bin/psql -U postgres -c "CREATE DATABASE phrygianworks;"
```

### Step 4 - Create schema and tables:

``` 
/opt/lampp/bin/psql -U postgres -d phrygianworks -f sql/01_init_db.sql 
```

### Step 5 - Load sample database:

```
/opt/lampp/bin/psql -U postgres -d phrygianworks -f sql/02_data_load.sql
```

### Step 6 - Config. database creds:

Create ```includes/creds.php``` with:
```
cp includes/creds.example.php includes/creds.php
```

Edit ```includes/creds.php``` with your local PostgreSQL credentials:

```
<?php
$host = 'localhost';
$port = '5432';
$dbname = 'phrygianworks';
$dbuser = 'postgres';
$dbpass = 'your_password_here';
?>
```

# Testing

Open ```http://localhost/phrygian/index.php``` in your browser of choice (preferably Firefox,Chrome or Opera).

For testing purposes, you can make a user be a admin,tech and/or instructor by following these steps:

- Connect to the sql database:
```
/opt/lampp/bin/psql -U postgres -d phrygianworks
```
- Once inside, enter the following sql query:
```
SET search_path TO project;
```
- Make them an employee (required parent for all roles)
```
INSERT INTO employees (user_id, hire_date, salary)
VALUES (11, CURRENT_DATE, 30000)
ON CONFLICT (user_id) DO NOTHING;
```

- Give them Administrator role
```
INSERT INTO administrators (user_id, access_level)
VALUES (11, 'FULL_ACCESS')
ON CONFLICT (user_id) DO NOTHING;
```

- Give them Technician role (requires specialization)
```
INSERT INTO technicians (user_id, specialization, years_of_experience)
VALUES (11, 'Guitar', 5)
ON CONFLICT (user_id) DO NOTHING;
```
- Give them Instructor role
```
INSERT INTO instructors (user_id, specialization, years_of_experience, biography)
VALUES (11, 'Piano', 3, 'Short bio')
ON CONFLICT (user_id) DO NOTHING;
```