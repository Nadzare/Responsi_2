CREATE DATABASE latihan_1;

USE latihan_1;

CREATE TABLE `user` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `username` varchar(100),
    `password` varchar(200),
    PRIMARY KEY (`id`)
);