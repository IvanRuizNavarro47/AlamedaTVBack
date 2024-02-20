drop table if exists comentario;
drop table if exists etiqueta_video;
drop table if exists etiqueta;
drop table if exists me_gusta;
drop table if exists no_me_gusta;
drop table if exists visualizacion;
drop table if exists video;
drop table if exists subscripcion;
drop table if exists canal;
drop table if exists mensaje;
drop table if exists notificacion;
drop table if exists token_acceso;
drop table if exists usuario;
drop table if exists tipo_notificacion;
drop table if exists rol;

create table rol
(
    id serial not null,
    nombre varchar(100),
    primary key (id)
);

create table tipo_notificacion
(
    id serial not null,
    nombre varchar(100),
    primary key (id)
);

create table usuario
(
    id serial not null,
    username varchar(50) not null,
    password varchar(50) not null,
    id_rol int4 not null,
    nombre varchar(50),
    apellidos varchar(100),
    fecha_nacimiento timestamp(6),
    email varchar(50) not null,
    cuenta_verificada bool,
    primary key (id),
    constraint rol_usuario_fk foreign key (id_rol) references rol (id)
);

create table token_acceso
(
    id serial not null,
    token varchar(800),
    fecha_expiracion timestamp(6) default now(),
    id_usuario int4 not null,
    primary key (id),
    constraint token_usuario_fk foreign key (id_usuario) references usuario (id)
);

create table notificacion
(
    id serial not null,
    descripcion varchar(255),
    id_tipo int4 not null,
    visto bool,
    fecha timestamp(6) default now(),
    id_usuario int4 not null,
    primary key (id),
    constraint notificacion_usuario_fk foreign key (id_usuario) references usuario (id),
    constraint notificacion_tipo_fk foreign key (id_tipo) references tipo_notificacion (id)
);

create table mensaje
(
    id serial not null,
    mensaje varchar(500),
    fecha_hora timestamp(6) default now(),
    id_emisor int4 not null,
    id_receptor int4 not null,
    primary key (id),
    constraint mensaje_emisor_fk foreign key (id_emisor) references usuario (id),
    constraint mensaje_receptor_fk foreign key (id_receptor) references usuario (id)
);

create table canal
(
    id serial not null,
    descripcion varchar(500),
    fecha_creacion timestamp(6) default now(),
    url_imagen varchar(500),
    id_usuario int4 not null,
    primary key (id),
    constraint canal_usuario_fk foreign key (id_usuario) references usuario (id)
);

create table subscripcion
(
    id serial not null,
    id_canal int4 not null,
    id_usuario int4 not null,
    primary key (id),
    constraint subscripcion_canal_fk foreign key (id_canal) references canal (id),
    constraint subscripcion_usuario_fk foreign key (id_usuario) references usuario (id)
);

create table video
(
    id serial not null,
    titulo varchar(100) not null,
    url varchar(500) not null,
    fecha_publicacion timestamp(6) default now() not null,
    descripcion varchar(1000),
    id_canal int4 not null,
    primary key (id),
    constraint video_canal_fk foreign key (id_canal) references canal (id)
);

create table visualizacion
(
    id serial not null,
    id_usuario int4 not null,
    id_video int4 not null,
    primary key (id),
    constraint visualizacion_usuario_fk foreign key (id_usuario) references usuario (id),
    constraint visualizacion_video_fk foreign key (id_video) references video (id)
);

create table me_gusta
(
    id serial not null,
    me_gusta boolean,
    id_video int4 not null,
    id_usuario int4 not null,
    primary key (id),
    constraint me_gusta_video_fk foreign key (id_video) references video (id),
    constraint me_gusta_usuario_fk foreign key (id_usuario) references usuario (id)
);

create table no_me_gusta
(
    id serial not null,
    no_me_gusta boolean,
    id_video int4 not null,
    id_usuario int4 not null,
    primary key (id),
    constraint no_me_gusta_video_fk foreign key (id_video) references video (id),
    constraint no_me_gusta_usuario_fk foreign key (id_usuario) references usuario (id)
);

create table etiqueta
(
    id serial not null,
    nombre varchar(50),
    primary key (id)
);

create table etiqueta_video
(
    id serial not null,
    id_etiqueta int4 not null,
    id_video int4 not null,
    primary key (id),
    constraint etiqueta_etiqueta_fk foreign key (id_etiqueta) references etiqueta (id),
    constraint etiqueta_video_fk foreign key (id_video) references video (id)
);

create table comentario
(
    id serial not null,
    contenido varchar(500),
    fecha_publicacion timestamp(6) default now(),
    id_video int4 not null,
    id_usuario int4,
    primary key (id),
    constraint comentario_video_fk foreign key (id_video) references video (id),
    constraint comentario_usuario_fk foreign key (id_usuario) references usuario (id)
);
