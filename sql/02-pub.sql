create table pub
(
    id      integer not null
        constraint pub_pk
            primary key autoincrement,
    subject text not null,
    content text not null,
    rating  real
);
