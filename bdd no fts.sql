CREATE TABLE usuarios (
  id INT PRIMARY KEY AUTO_INCREMENT,
  email VARCHAR(100) NOT NULL,
  clave VARCHAR(256) NOT NULL
);

CREATE TABLE estado (
  id_estado INT PRIMARY KEY AUTO_INCREMENT,
  nombre_estado VARCHAR(20) NOT NULL UNIQUE
);

CREATE TABLE experiencia (
  id_exp INT PRIMARY KEY AUTO_INCREMENT,
  nombre_exp VARCHAR(20) NOT NULL UNIQUE
);

CREATE TABLE tipos (
  id_tipo INT PRIMARY KEY AUTO_INCREMENT,
  nombre_tipo VARCHAR(50) NOT NULL
);

CREATE TABLE fase (
  id_fase INT PRIMARY KEY AUTO_INCREMENT,
  nombre_fase VARCHAR(50) NOT NULL
);

CREATE TABLE solicitudes (
  id INT PRIMARY KEY AUTO_INCREMENT,
  nombre_mascota VARCHAR(50) NOT NULL,
  descripcion VARCHAR(200),
  imagen VARCHAR(500),
  nombre_contacto VARCHAR(100) NOT NULL,
  telefono_contacto VARCHAR(20) NOT NULL,
  email_contacto VARCHAR(100),
  id_tipo INT NOT NULL,
  id_estado INT NOT NULL,
  id_fase INT NOT NULL,
  fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_tipo) REFERENCES tipos(id_tipo)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  FOREIGN KEY (id_estado) REFERENCES estado(id_estado)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  FOREIGN KEY (id_fase) REFERENCES fase(id_fase)
    ON DELETE CASCADE
    ON UPDATE CASCADE
);

CREATE TABLE eventos (
  id INT PRIMARY KEY AUTO_INCREMENT,
  titulo VARCHAR(255) NOT NULL,
  contenido TEXT NOT NULL,
  id_usuarios INT NOT NULL,
  fecha_evento DATE NOT NULL,
  fecha_publicacion DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_usuarios) REFERENCES usuarios(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
);

CREATE TABLE adoptantes (
  id INT PRIMARY KEY AUTO_INCREMENT,
  nombre VARCHAR(100) NOT NULL,
  telefono VARCHAR(20) NOT NULL,
  email VARCHAR(100) NOT NULL,
  descripcion VARCHAR(200),
  id_exp INT NOT NULL,
  FOREIGN KEY (id_exp) REFERENCES experiencia(id_exp)
    ON DELETE CASCADE
    ON UPDATE CASCADE
);

CREATE TABLE solicitudes_adoptantes (
  id INT PRIMARY KEY AUTO_INCREMENT,
  id_solicitud INT NOT NULL,
  id_adoptante INT NOT NULL,
  fecha_solicitud TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_solicitud) REFERENCES solicitudes(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  FOREIGN KEY (id_adoptante) REFERENCES adoptantes(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
);


INSERT INTO usuarios (email, clave) VALUES 

("test@test.com",SHA2('123456',256));

INSERT INTO fase (nombre_fase) VALUES
  ('Pendiente'),
  ('Aprobada'),
  ('Rechazada');


INSERT INTO estado (nombre_estado) VALUES 
('Perdido'),
('Adopcion'),
('Adoptar');

INSERT INTO tipos (nombre_tipo) VALUES 
('Perro'),
('Gato');

INSERT INTO experiencia (nombre_exp) VALUES
('Baja'),
('Alta');

INSERT INTO solicitudes (
  nombre_mascota,
  descripcion,
  imagen,
  nombre_contacto,
  telefono_contacto,
  email_contacto,
  id_tipo,
  id_estado,
  id_fase
)
VALUES (
  'Luna',
  'Perra mestiza de tamaño mediano, muy cariñosa y juguetona.',
  '6.jpg',
  'María González',
  '1123456789',
  'maria.gonzalez@example.com',
  1, 
  1,  
  2 
),
(
  'Rocco',
  'Perro loco',
  '77.jpg',
  'Pedro Mazzei',
  '1123456789',
  'pedro@test.com',
  1,  
  1, 
  2  
),
(
  'bola de nieve',
  'gata loca',
  '2.jpg',
  'Antonella Binasco',
  '1123456789',
  'anto@test.com',
  2,  
  2, 
  2  
), 
(
  'Facu',
  ' Perro chistoso',
  '5.jpg',
  ' Lola Gomez',
  '1123456789',
  'Lola@test.com',
  2,  
  2, 
  2  
);



