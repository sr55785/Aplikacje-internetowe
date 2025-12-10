create table Samochody
(
    ID integer not null
        constraint Samochody_pk
            primary key autoincrement,
    Marka text,
    Model text
);