use `blogDB`;
create table `users`(
	`id` int(11) unsigned auto_increment primary key not null,
    `username` varchar(50) not null,
    `email` varchar(70) unique not null,
    `password` varchar(100) unique not null
);

create table `posts`(
	`id` int(11) unsigned auto_increment primary key not null,
    `image` text null,
    `title` varchar(200) not null,
    `body` text not null,
	`created_at` timestamp,
    `user_id` int(11) unsigned not null,
    constraint `user_fk` foreign key (`user_id`) references users(`id`) on delete cascade on update cascade
);