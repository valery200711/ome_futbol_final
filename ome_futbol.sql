CREATE DATABASE ome_futbol;

USE ome_futbol;

CREATE TABLE equipos(
id_equipos INT AUTO_INCREMENT PRIMARY KEY,
nombre VARCHAR(100) NOT NULL UNIQUE , 
foto VARCHAR(255) DEFAULT 'img/equipos/sin_foto_eq.png' 
);

CREATE TABLE jugadores(
id_jugadores INT AUTO_INCREMENT PRIMARY KEY,
id_equipo INT NOT NULL,
nombre VARCHAR(100) NOT NULL ,
foto VARCHAR(255) DEFAULT 'img/jugadores/sin_foto_jg.png' ,
rol enum(
    "jugador",
    "arquero"
) NOT NULL,
capitan BOOLEAN NOT NULL ,
Foreign Key (id_equipo) REFERENCES equipos(id_equipos) ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE partidos (
id_partidos INT AUTO_INCREMENT PRIMARY KEY,
id_local INT NOT NULL, 
id_visitante INT NOT NULL , 
fecha DATETIME NOT NULL,
FOREIGN KEY (id_local) REFERENCES equipos(id_equipos) ON DELETE CASCADE ON UPDATE CASCADE ,
FOREIGN KEY (id_visitante) REFERENCES equipos(id_equipos) ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE estadisticas_jugadores(
id_estadisticas_jugadores INT AUTO_INCREMENT PRIMARY KEY NOT NULL ,
id_partido INT NOT NULL ,
id_jugador INT NOT NULL ,
goles INT DEFAULT 0 ,
asistencias INT DEFAULT 0 ,
faltas INT DEFAULT 0 ,
tarjetas_amarillas INT DEFAULT 0 ,
tarjetas_rojas INT DEFAULT 0 ,
FOREIGN KEY (id_partido) REFERENCES partidos (id_partidos) ON DELETE CASCADE ON UPDATE CASCADE ,
FOREIGN KEY (id_jugador) REFERENCES jugadores (id_jugadores) ON DELETE CASCADE ON UPDATE CASCADE

);



CREATE TABLE cuentas(
id_cuentas INT PRIMARY KEY AUTO_INCREMENT NOT NULL ,
usuario VARCHAR(100) NOT NULL UNIQUE ,
contrasena VARCHAR(20) NOT NULL 

) ;

INSERT INTO equipos (nombre)VALUES
("11´2") ,
("11´1") ,

("10´3") ,
("10´2") ,
("10´1") ,

("9´2") ,
("9´1") ,


("8´4") ,
("8´2") ,
("8´1") ;

INSERT INTO jugadores (id_equipo, nombre, rol ,capitan) VALUES

(1,"anderson","jugador", TRUE ) ,
(1,"steven","jugador", FALSE ) ,
(1,"brandon","jugador", FALSE ) ,

(2,"mateo", "jugador", TRUE ) ,
(2,"luis","arquero", FALSE ) ,
(2,"juan david","jugador", FALSE ) ,

(3,"juan","jugador", TRUE ) ,
(3,"ivan","jugador", FALSE ) ,
(3,"alejandro","jugador", FALSE ) ,

(4,"manuel", "jugador", TRUE ) ,
(4,"andres","arquero", FALSE ) ,
(4,"dylan","jugador", FALSE ) ,

(5,"brian","jugador", TRUE ) ,
(5,"carlos","jugador", FALSE ) ,
(5,"camilo","jugador", FALSE ) ,

(6,"santiago", "jugador", TRUE ) ,
(6,"steven H","arquero", FALSE ) ,
(6,"lian","jugador", FALSE ) ,

(7,"angel","jugador", TRUE ) ,
(7,"stiward","jugador", FALSE ) ,
(7,"felipe","jugador", FALSE ) ,

(8,"pablo", "jugador", TRUE ) ,
(8,"juan","arquero", FALSE ) ,
(8,"adrian","jugador", FALSE ) ,

(9,"alan","jugador", TRUE ) ,
(9,"michael","jugador", FALSE ) ,
(9,"mario","jugador", FALSE ) ,

(10,"jose", "jugador", TRUE ) ,
(10,"david","arquero", FALSE ) ,
(10,"daniel","jugador", FALSE ) ;

INSERT INTO partidos (id_local, id_visitante, fecha)VALUES
(1, 2, "2024-07-30") ,
(2, 1, "2024-07-30") ,
(2, 1, "2024-10-30") ,

(3, 4, "2024-07-30") ,
(3, 4, "2024-07-30") ,
(3, 4, "2024-10-30") ,

(5, 6, "2024-07-30") ,
(5, 6, "2024-07-30") ,
(6, 5, "2024-10-30") ,

(7, 8, "2024-07-30") ,
(7, 8, "2024-07-30") ,
(8, 7, "2024-10-30") ,

(9, 10, "2024-07-30") ,
(9, 10, "2024-07-30") ,
(10, 9, "2024-10-30") ;


INSERT INTO estadisticas_jugadores (id_jugador, id_partido, goles, asistencias, faltas , tarjetas_amarillas, tarjetas_rojas)VALUES
(1, 1, 10, 2, 4, 2, 0) ,
(1, 2, 6, 8, 2, 0, 0) ,

(3, 1, 0, 3, 0, 0, 0) ,
(3, 2, 1, 5, 0, 0, 1) ,

(4, 1, 21, 1, 10, 1, 0) ,
(4, 2, 15, 4, 9, 0, 0) ,

(6, 1, 1, 2, 0, 0, 0) ,
(6, 2, 5, 4, 0, 4, 2) ,

(7, 3, 5, 2, 4, 2, 0) ,
(7, 4, 0, 8, 2, 0, 0) ,

(9, 3, 2, 3, 0, 0, 0) ,
(9, 4, 1, 5, 0, 0, 1) ,

(10, 3, 1, 1, 10, 1, 0) ,
(10, 4, 0, 4, 9, 0, 0) ,

(12, 3, 1, 2, 0, 0, 0) ,
(12, 4, 2, 4, 0, 4, 2) ,

(13, 5, 1, 2, 4, 2, 0) ,
(13, 6, 4, 8, 2, 0, 0) ,

(15, 5, 0, 3, 0, 0, 0) ,
(15, 6, 5, 5, 0, 0, 1) ,

(16, 5, 6, 1, 10, 1, 0) ,
(16, 6, 5, 4, 9, 0, 0) ,

(18, 5, 1, 2, 0, 0, 0) ,
(18, 6, 5, 4, 0, 4, 2) ,

(19, 7, 5, 2, 4, 2, 0) ,
(19, 8, 6, 8, 2, 0, 0) ,

(21, 7, 2, 3, 0, 0, 0) ,
(21, 8, 4, 5, 0, 0, 1) ,

(22, 7, 6, 1, 10, 1, 0) ,
(22, 8, 5, 4, 9, 0, 0) ,

(24, 7, 1, 2, 0, 0, 0) ,
(24, 8, 5, 4, 0, 4, 2) ,

(25, 9, 5, 2, 4, 2, 0) ,
(25, 10, 6, 8, 2, 0, 0) ,

(27, 9, 2, 3, 0, 0, 0) ,
(27, 10, 4, 5, 0, 0, 1) ,

(28, 9, 6, 1, 10, 1, 0) ,
(28, 10, 5, 4, 9, 0, 0) ,

(30, 9, 1, 2, 0, 0, 0) ,
(30, 10, 5, 4, 0, 4, 2) ;

INSERT INTO cuentas (usuario, contrasena)VALUES
("mateo", "mateo122") ,
("valery", "vale123") ,
("joseph", "joseph123") ;

-- estadisticas de todos los jugadores

create view estadisticas_totales as
select id_jugador ,E.nombre as equipo , J.nombre as jugador , J.foto as foto ,
J.rol as posicion , count(id_partido) as partidos , 
sum(goles) as goles_hechos , 
sum(asistencias) as asistencias , sum(faltas) as faltas , 
sum(tarjetas_amarillas) as amarillas , sum(tarjetas_rojas) as rojas
from estadisticas_jugadores as EJ
left join jugadores as J on EJ.id_jugador = J.id_jugadores
left join equipos as E on E.id_equipos = J.id_equipo
group by id_jugador ;


-- calcular goleadores

create view goleadores as 
select id_jugador , equipo , jugador , foto , goles_hechos as goles from estadisticas_totales
group by  id_jugador , goles asc
having goles order by goles desc limit 3 ;

-- consultar partidos 

create view partidos_proximos as
SELECT id_partidos , P.id_local as local , P.id_visitante as visitante , fecha FROM partidos as P 
join equipos as E on E.id_equipos = P.id_local or E.id_equipos = P.id_local where fecha >= CURDATE() 
group by id_partidos
;

-- estadisticas para posiciones

CREATE VIEW tarjetas_amarillas AS
SELECT
    p.id_partidos ,
    SUM(CASE
            WHEN j.id_equipo = p.id_local THEN ej.tarjetas_amarillas
            ELSE 0
        END) AS tarjetas_amarillas_local,
    SUM(CASE
            WHEN j.id_equipo = p.id_visitante THEN ej.tarjetas_amarillas
            ELSE 0
        END)AS tarjetas_amarillas_visitante
FROM
    partidos AS p
    JOIN estadisticas_jugadores AS ej ON p.id_partidos = ej.id_partido
    JOIN jugadores j ON ej.id_jugador = j.id_jugadores
GROUP BY p.id_partidos;

CREATE VIEW tarjetas_rojas AS
SELECT
    p.id_partidos,
    SUM(CASE
            WHEN j.id_equipo = p.id_local THEN ej.tarjetas_rojas
            ELSE 0
        END) AS tarjetas_rojas_local,
    SUM(CASE
            WHEN j.id_equipo = p.id_visitante THEN ej.tarjetas_rojas
            ELSE 0
        END) AS tarjetas_rojas_visitante
FROM
    partidos AS p
    JOIN estadisticas_jugadores ej ON p.id_partidos = ej.id_partido
    JOIN jugadores AS j ON ej.id_jugador = j.id_jugadores
GROUP BY p.id_partidos;

CREATE VIEW faltas AS
SELECT
    p.id_partidos,
    SUM(
        CASE
            WHEN j.id_equipo = p.id_local THEN ej.faltas
            ELSE 0
        END) AS faltas_local,
    SUM(
        CASE
            WHEN j.id_equipo = p.id_visitante THEN ej.faltas
            ELSE 0
        END) AS faltas_visitante
FROM
    partidos as p
    JOIN estadisticas_jugadores AS ej ON p.id_partidos = ej.id_partido
    JOIN jugadores AS j ON ej.id_jugador = j.id_jugadores
GROUP BY p.id_partidos;

CREATE VIEW goles AS
SELECT
    p.id_partidos ,
    SUM(
        CASE
            WHEN j.id_equipo = p.id_local THEN ej.goles
            ELSE 0
        END) AS goles_local,
    SUM(
        CASE
            WHEN j.id_equipo = p.id_visitante THEN ej.goles
            ELSE 0
        END) AS goles_visitante
FROM
    partidos AS p
    JOIN estadisticas_jugadores AS ej ON p.id_partidos = ej.id_partido
    JOIN jugadores AS j ON ej.id_jugador = j.id_jugadores
GROUP BY p.id_partidos ;

-- posiciones

CREATE VIEW posiciones as
SELECT
    E.id_equipos,
    E.nombre,
    E.foto, 
    COUNT(P.id_partidos) AS partidos_jugados,
    SUM(
        CASE
            WHEN G.goles_local > G.goles_visitante
            AND p.id_local = E.id_equipos THEN 1
            WHEN G.goles_visitante > G.goles_local
            AND P.id_visitante = E.id_equipos THEN 1
            ELSE 0
        END
    ) AS partidos_ganados,
    SUM(
        CASE
            WHEN G.goles_local = G.goles_visitante THEN 1
            ELSE 0
        END
    ) AS partidos_empatados,
    SUM(
        CASE
            WHEN G.goles_local < G.goles_visitante
            AND P.id_local = E.id_equipos THEN 1
            WHEN G.goles_visitante < G.goles_local
            AND P.id_visitante = E.id_equipos  THEN 1
            ELSE 0
        END
    ) AS partidos_perdidos,
    SUM(
        CASE
            WHEN P.id_local = E.id_equipos THEN G.goles_local
            ELSE G.goles_visitante
        END
    ) AS goles_favor,
    SUM(
        CASE
            WHEN P.id_local = E.id_equipos THEN G.goles_visitante
            ELSE G.goles_local
        END
    ) AS goles_contra,
    (
        3 * SUM(
            CASE
                WHEN G.goles_local > G.goles_visitante
                AND P.id_local = E.id_equipos THEN 1
                WHEN G.goles_visitante > G.goles_local
                AND P.id_visitante = E.id_equipos THEN 1
			ELSE 0
            END
        )
    ) + (
        1 * SUM(
            CASE
                WHEN G.goles_local = G.goles_visitante THEN 1
			ELSE 0
            END
        )
    ) AS puntos
FROM
    equipos AS E
    LEFT JOIN partidos AS p ON E.id_equipos = p.id_local
    OR E.id_equipos = P.id_visitante
    LEFT JOIN goles AS G ON p.id_partidos = G.id_partidos
GROUP BY E.id_equipos
ORDER BY puntos DESC ;

-- calcular malla menos vencida

create view arqueros as 
select foto , puntos, partidos_jugados , nombre , goles_contra as goles , goles_favor from posiciones
group by  id_equipos , goles asc
having partidos_jugados order by partidos_jugados desc , goles asc, puntos desc , goles_favor desc limit 3  ;