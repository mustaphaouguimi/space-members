use espace_member_db;
ALTER TABLE centers ADD constraint fk_center-admin
Foreign Key (admin_id) REFERENCES members(id);
ALTER TABLE members ADD COLUMN centres_id INT NOT NULL;

ALTER TABLE members ADD CONSTRAINT fk_centres_id 
Foreign Key (centres_id) REFERENCES centres(id);

insert into members(nom,prenom,email,password,centres_id,formations_id) 
VALUES('léa','Martin','lea.martin@example.com','$2y$12$AL5R7fH89OhOy/YuYYSQn.bVqyMvJ2GaVX2W7ptlyTrZMk2OPZ5yK',1,1),
('Hugo','Bernard','hugo.bernard@example.com','$2y$12$AL5R7fH89OhOy/YuYYSQn.bVqyMvJ2GaVX2W7ptlyTrZMk2OPZ5yK',1,1),
('Emma','Laurent','emma.laurent@example.com','$2y$12$AL5R7fH89OhOy/YuYYSQn.bVqyMvJ2GaVX2W7ptlyTrZMk2OPZ5yK',1,2),
('Lucas','Moreau','lucas.moreau@example.com ','$2y$12$AL5R7fH89OhOy/YuYYSQn.bVqyMvJ2GaVX2W7ptlyTrZMk2OPZ5yK',1,1),
('Chloé','Petit','chloe.petit@example.com ','$2y$12$AL5R7fH89OhOy/YuYYSQn.bVqyMvJ2GaVX2W7ptlyTrZMk2OPZ5yK',1,3),
('Nathan','Roux','nathan.roux@example.com','$2y$12$AL5R7fH89OhOy/YuYYSQn.bVqyMvJ2GaVX2W7ptlyTrZMk2OPZ5yK',1,2);

INSERT INTO formations(nom,centres_id) 
VALUES('Développement web',1),
('Design graphique',1),
('Data',1),
('Cybersécurité',1)