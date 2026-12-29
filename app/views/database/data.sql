DROP DATABASE IF EXISTS library_db;
CREATE DATABASE library_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE library_db;

CREATE TABLE roles (
    role_id   INT AUTO_INCREMENT PRIMARY KEY,
    role_name VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE users (
    user_id         INT AUTO_INCREMENT PRIMARY KEY,
    role_id         INT NOT NULL,
    full_name       VARCHAR(100) NOT NULL,
    email           VARCHAR(150) NOT NULL UNIQUE,
    phone           VARCHAR(20),
    password        VARCHAR(255) NOT NULL,  
    account_status  VARCHAR(20) NOT NULL,
    violation_count INT NOT NULL DEFAULT 0,
    FOREIGN KEY (role_id) REFERENCES roles(role_id)
);

CREATE TABLE categories (
    category_id   INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    description   VARCHAR(255)
);

CREATE TABLE books (
    book_id          INT AUTO_INCREMENT PRIMARY KEY,
    category_id      INT NOT NULL,
    title            VARCHAR(255) NOT NULL,
    author           VARCHAR(150),
    publisher        VARCHAR(150),
    publication_year INT,
    cover_image      VARCHAR(500),          -- đường dẫn ảnh
    description      TEXT,
    is_hidden        BOOLEAN NOT NULL DEFAULT FALSE,
    isbn             VARCHAR(20) UNIQUE,
    FOREIGN KEY (category_id) REFERENCES categories(category_id)
);

CREATE TABLE book_copies (
    copy_id     INT AUTO_INCREMENT PRIMARY KEY,
    book_id     INT NOT NULL,
    copy_code   VARCHAR(50) NOT NULL UNIQUE,
    copy_status VARCHAR(20) NOT NULL,
    UNIQUE (copy_id, book_id),
    FOREIGN KEY (book_id) REFERENCES books(book_id)
);

CREATE TABLE borrows (
    borrow_id      INT AUTO_INCREMENT PRIMARY KEY,
    user_id        INT NOT NULL,
    confirmed_by   INT NULL,
    borrow_code    VARCHAR(50) NOT NULL UNIQUE,
    requested_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    borrow_date    DATE,
    due_date       DATE,
    borrow_status  VARCHAR(20) NOT NULL,
    confirmed_at   DATETIME,
    is_violation BOOLEAN,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (confirmed_by) REFERENCES users(user_id)
);

CREATE TABLE borrow_details (
    detail_id           INT AUTO_INCREMENT PRIMARY KEY,
    borrow_id           INT NOT NULL,
    book_id             INT NOT NULL,
    copy_id             INT NULL,
    return_requested_at DATETIME,
    returned_at         DATETIME,
    detail_status       VARCHAR(20) NOT NULL,
    FOREIGN KEY (borrow_id) REFERENCES borrows(borrow_id),
    FOREIGN KEY (book_id) REFERENCES books(book_id),
    -- đảm bảo bản sao được gán đúng là của cuốn sách đã yêu cầu
    FOREIGN KEY (copy_id, book_id) REFERENCES book_copies(copy_id, book_id)
);
USE library_db;

INSERT INTO roles (role_id, role_name) VALUES
(1, 'Admin'), (2, 'Member');

INSERT INTO users (user_id, role_id, full_name, email, phone, password, account_status, violation_count) VALUES
(1, 1, 'Nguyễn Văn An', 'an@example.com',   '0900000001', 'an123#', 'ACTIVE', 0),
(2, 1, 'Trần Thị Bình', 'binh@example.com', '0900000002', 'binh456@', 'ACTIVE', 0),
(3, 2, 'Lê Minh Châu',  'chau@example.com', '0900000003', 'chau987!', 'ACTIVE', 0),
(4, 2, 'Phạm Quốc Dũng','dung@example.com', '0900000004', 'dung567#', 'ACTIVE', 0);

INSERT INTO categories (category_id, category_name, description) VALUES
(1, 'Công nghệ thông tin', 'Sách lập trình và cơ sở dữ liệu'),
(2, 'Kinh tế', 'Sách kinh tế, quản trị'),
(3, 'Bài học', 'Bài học cuộc sống'),
(4, 'Văn học', 'Truyện và tiểu thuyết');

INSERT INTO books (book_id, category_id, title, author, publisher, publication_year, cover_image, description, is_hidden, isbn) VALUES
(1, 1, 'Nhập môn cơ sở dữ liệu', 'Nguyễn Văn Triều', 'NXB Giáo Dục', 2022, 'images/anh1.jpg', 'Kiến thức cơ bản về CSDL', FALSE, '10001'),
(2, 1, 'Lập trình Java cơ bản',  'Lý Văn Tuấn', 'NXB Giáo Dục', 2023, 'images/anh2.jpg', 'Java cho người mới',       FALSE, '20002'),
(3, 2, 'Quản trị học đại cương', 'Trân Thị Thùy Dương', 'NXB Giáo Dục', 2021, 'images/anh3.jpg', 'Nguyên lý quản trị',       FALSE, '30003'),
(4, 3, 'Tuyển tập truyện ngắn',  'Hồ Anh Đào', 'NXB Văn Học', 2020, 'images/anh4.jpg', 'Truyện ngắn chọn lọc',     FALSE, '40004'),
(5, 3, 'Tuyển tập truyện ngắn',  'Hồ Anh Mai', 'NXB Văn Học', 2020, 'images/anh5.jpg', 'Truyện ngắn chọn lọc',     FALSE, '50005'),
(6, 1, 'Lập trình Java cơ bản',  'Lý Văn Nhật', 'NXB Giáo Dục', 2023, 'images/anh6.jpg', 'Java cho người mới',       FALSE, '60006');

INSERT INTO book_copies (copy_id, book_id, copy_code, copy_status) VALUES
(1, 1, 'CSDL-001', 'AVAILABLE'),
(2, 1, 'CSDL-002', 'AVAILABLE'),
(3, 2, 'JAVA-001', 'BORROWED'),
(4, 3, 'QTH-001',  'BORROWED'),
(5, 4, 'VH-001',   'AVAILABLE');

INSERT INTO borrows (borrow_id, user_id, confirmed_by, borrow_code, requested_at, borrow_date, due_date, borrow_status, confirmed_at, is_violation) VALUES
(1, 3, 2,    'PM001', '2026-12-01 08:00:00', '2026-12-01', '2026-12-15', 'RETURNED',  '2026-12-01 09:00:00',false ),
(2, 3, 2,    'PM002', '2026-12-20 10:00:00', '2026-12-20', '2027-01-03', 'BORROWING', '2026-12-20 10:30:00', false),
(3, 4, 2,    'PM003', '2026-12-01 14:00:00', '2026-12-01', '2026-12-15', 'OVERDUE',   '2026-12-01 14:30:00', true),
(4, 3, NULL, 'PM004', '2026-12-28 09:00:00', NULL, NULL, 'PENDING', NULL, false);

INSERT INTO borrow_details (detail_id, borrow_id, book_id, copy_id, return_requested_at, returned_at, detail_status) VALUES
(1, 1, 1, 1,    '2026-12-10 08:30:00', '2026-12-10 09:00:00', 'RETURNED'),
(2, 2, 2, 3,    NULL, NULL, 'BORROWING'),
(3, 3, 3, 4,    NULL, NULL, 'OVERDUE'),
(4, 4, 1, NULL, NULL, NULL, 'PENDING');

