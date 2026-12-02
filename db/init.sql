set names utf8mb4;

create table usuarios (
  id int auto_increment primary key,
  nombre varchar(80) not null,
  email varchar(120) not null unique,
  password varchar(255) not null,
  fecha_registro timestamp default current_timestamp
) engine=innodb default charset=utf8mb4;

create table campañas (
  id int auto_increment primary key,
  usuario_id int not null,
  titulo varchar(120) not null,
  beneficiario varchar(120) not null,
  tipo enum('persona','empresa') not null,
  categoria enum('medica','educacion','emergencia','animales','otros') not null,
  pais varchar(60) not null,
  descripcion text not null,
  imagen_url varchar(255) default null,
  meta decimal(10,2) not null,
  fecha_creacion timestamp default current_timestamp,
  foreign key (usuario_id) references usuarios(id) on delete cascade
) engine=innodb default charset=utf8mb4;

create table donaciones (
  id int auto_increment primary key,
  campaña_id int not null,
  usuario_id int not null,
  cantidad decimal(10,2) not null,
  fecha timestamp default current_timestamp,
  foreign key (campaña_id) references campañas(id) on delete cascade,
  foreign key (usuario_id) references usuarios(id) on delete cascade
) engine=innodb default charset=utf8mb4;

insert into usuarios (nombre, email, password) values
  ('Admin', 'admin@plsfundme.com', '123456'),
  ('Anas', 'anas@plsfundme.com', '123456');

insert into campañas (usuario_id, titulo, beneficiario, tipo, categoria, pais, descripcion, meta) values
  (1, 'Operación de corazón para Katherine', 'Katherine', 'persona', 'medica', 'España', 'Katherine necesita una operación urgente que su seguro no cubre. Cualquier ayuda nos acerca a verla recuperada.', 12000),
  (1, 'Casa nueva tras el incendio', 'Ian Ortega', 'persona', 'emergencia', 'España', 'Un incendio destruyó nuestro hogar y lo perdimos todo. Buscamos reunir lo necesario para empezar de nuevo.', 8000),
  (1, 'Silla de ruedas eléctrica para Raul', 'Raul Salas', 'persona', 'medica', 'México', 'Raul perdió la movilidad tras un accidente y necesita una silla eléctrica para volver a ser independiente.', 2500),
  (1, 'Estudios universitarios para Karim', 'Karim Benali', 'persona', 'educacion', 'Marruecos', 'Karim ha sacado la mejor nota de su instituto pero su familia no puede pagar la matrícula universitaria.', 3500),
  (1, 'Agua potable para una aldea', 'Directiva Manantial', 'empresa', 'emergencia', 'Kenia', 'Construiremos un pozo que dará agua limpia a más de 300 personas de una aldea rural.', 15000),
  (1, 'Comedor social del barrio', 'Inspectora Mano Amiga', 'empresa', 'otros', 'España', 'Mantenemos un comedor que sirve 150 comidas diarias a familias sin recursos. Necesitamos cubrir los gastos del invierno.', 6000),
  (1, 'Refugio para perros abandonados', 'DONG Huellas', 'empresa', 'animales', 'Argentina', 'Queremos ampliar nuestro refugio para poder acoger a 40 perros más y darles atención veterinaria.', 5000),
  (1, 'Material escolar para 200 niños', 'Young Apprentice', 'empresa', 'educacion', 'Perú', 'Compraremos cuadernos, libros y mochilas para niños de escuelas rurales de los Andes.', 4000);

insert into donaciones (campaña_id, usuario_id, cantidad) values
  (1, 2, 9000),
  (2, 2, 1500),
  (3, 2, 300),
  (4, 2, 2000),
  (5, 2, 3000),
  (6, 2, 4500),
  (7, 2, 500),
  (8, 2, 1200);