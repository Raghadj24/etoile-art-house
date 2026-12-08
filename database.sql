CREATE DATABASE IF NOT EXISTS etoile_gallery CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE etoile_gallery;

CREATE TABLE IF NOT EXISTS admins (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS paintings (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(180) NOT NULL,
  artist VARCHAR(150) DEFAULT NULL,
  category VARCHAR(100) NOT NULL DEFAULT 'Impressionist',
  description TEXT,
  price DECIMAL(10,2) NOT NULL,
  medium VARCHAR(150) DEFAULT NULL,
  dimensions VARCHAR(100) DEFAULT NULL,
  image VARCHAR(500) DEFAULT NULL,
  stock INT UNSIGNED NOT NULL DEFAULT 1,
  featured TINYINT(1) NOT NULL DEFAULT 0,
  active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(150) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(60) NOT NULL,
  address TEXT NOT NULL,
  notes TEXT,
  total DECIMAL(10,2) NOT NULL,
  status ENUM('New','Confirmed','Shipped','Completed','Cancelled') NOT NULL DEFAULT 'New',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS order_items (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id INT UNSIGNED NOT NULL,
  painting_id INT UNSIGNED NULL,
  painting_title VARCHAR(180) NOT NULL,
  unit_price DECIMAL(10,2) NOT NULL,
  quantity INT UNSIGNED NOT NULL,
  CONSTRAINT fk_order_items_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  CONSTRAINT fk_order_items_painting FOREIGN KEY (painting_id) REFERENCES paintings(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO paintings (title,artist,category,description,price,medium,dimensions,image,stock,featured,active) VALUES
('A Sky Full of Wishes','Étoile Studio','Dreamscapes','A luminous night sky, alive with movement, memory and golden light. A statement piece for rooms that need a little wonder.',185.00,'Giclée print on archival paper','50 × 70 cm','https://images.unsplash.com/photo-1541961017774-22349e4a1262?auto=format&fit=crop&w=1200&q=90',8,1,1),
('Where the Light Falls','Étoile Studio','Landscapes','Soft, expressive brushwork and a warm horizon capture the quiet magic of the last light of day.',220.00,'Fine art print','60 × 80 cm','https://images.unsplash.com/photo-1579783902614-a3fb3927b6a5?auto=format&fit=crop&w=1200&q=90',5,1,1),
('The Garden Remembers','Étoile Studio','Botanical','A joyful garden study filled with expressive colour, layered texture and the feeling of a slow summer afternoon.',145.00,'Giclée print on archival paper','40 × 50 cm','https://images.unsplash.com/photo-1577083552431-6e5fd01aa342?auto=format&fit=crop&w=1200&q=90',10,1,1),
('Blue Hour Reverie','Étoile Studio','Dreamscapes','Deep blues and restless strokes turn the evening sky into a place to get lost in.',195.00,'Fine art print','50 × 70 cm','https://images.unsplash.com/photo-1578301978693-85fa9c0320b9?auto=format&fit=crop&w=1200&q=90',6,0,1),
('A Study in Gold','Étoile Studio','Abstract','An expressive arrangement of warm gold, ochre and quiet neutrals. Designed to bring warmth to a considered space.',160.00,'Museum-quality art print','50 × 50 cm','https://images.unsplash.com/photo-1577083552431-6e5fd01aa342?auto=format&fit=crop&w=1200&q=90',4,0,1),
('The Quiet Bloom','Étoile Studio','Botanical','A small celebration of colour and growth, with painterly forms and a soft, intimate mood.',125.00,'Giclée print','30 × 40 cm','https://images.unsplash.com/photo-1579783901586-d88db74b4fe4?auto=format&fit=crop&w=1200&q=90',12,0,1);
