CREATE TABLE users(
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100),
    password VARCHAR(100),
    nama VARCHAR(100),
    email VARCHAR(100),
    nohp VARCHAR(20),
    alamat TEXT,
    foto VARCHAR(255)
);

INSERT INTO users(username,password,nama,email,nohp,alamat,foto)
VALUES(
'admin',
'123',
'Kim Jisoo',
'jisoo@gmail.com',
'08123456789',
'Cianjur',
'profile-default.png'
);

CREATE TABLE produk(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_produk VARCHAR(100),
    harga INT,
    gambar VARCHAR(255),
    deskripsi TEXT,
    rating FLOAT
);

INSERT INTO produk(nama_produk,harga,gambar,deskripsi,rating)
VALUES
('Tiramisu Cake',30000,'tiramisu.jpg','Cake tiramisu premium dan lembut',4.8),
('Birthday Cake',40000,'birthday.jpg','Cake ulang tahun premium',4.9),
('Nastar Cake',35000,'nastar.jpg','Cake nastar nanas manis',4.7),
('Strawberry Cake',35000,'strawberry.jpg','Cake strawberry fresh',4.6),
('Ice Cream',15000,'icecream.jpg','Ice cream vanilla',4.5),
('Donut Mix',35000,'donut.jpg','Mix donut variant',4.8);

CREATE TABLE pesanan(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_produk VARCHAR(100),
    harga INT,
    metode VARCHAR(50),
    tanggal DATETIME
);