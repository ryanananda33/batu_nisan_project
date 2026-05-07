CREATE DATABASE IF NOT EXISTS db_batu_nisan;
USE db_batu_nisan;

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `role` enum('admin', 'customer') NOT NULL DEFAULT 'customer',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
);

CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `description` text,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
);

CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `order_date` timestamp DEFAULT CURRENT_TIMESTAMP,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending', 'paid', 'processing', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
  `payment_receipt` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `custom_name` varchar(255) DEFAULT NULL,
  `custom_born_date` date DEFAULT NULL,
  `custom_died_date` date DEFAULT NULL,
  `custom_message` text,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE SET NULL
);

-- Insert default admin user (password: password)
INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES
('Administrator', 'admin@nisan.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert sample products
INSERT INTO `products` (`name`, `description`, `price`, `image`, `stock`) VALUES
('Nisan Marmer Putih', 'Batu nisan dari marmer putih asli dengan ukiran tulisan warna emas. Sangat elegan dan tahan lama.', 1500000.00, 'marmer_putih.jpg', 10),
('Nisan Granit Hitam', 'Batu nisan berbahan dasar granit hitam pekat yang kokoh, memberikan kesan mewah dan Berkah Alam.', 2500000.00, 'granit_hitam.jpg', 5),
('Nisan Keramik Standar', 'Batu nisan dengan bahan keramik berkualitas tinggi, desain sederhana namun tetap rapi.', 500000.00, 'keramik.jpg', 20);
