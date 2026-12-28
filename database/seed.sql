use espace_member_db;
ALTER TABLE centers ADD constraint fk_center-admin
Foreign Key (admin_id) REFERENCES members(id);
ALTER TABLE members ADD COLUMN centres_id INT NOT NULL;

ALTER TABLE members ADD CONSTRAINT fk_centres_id 
Foreign Key (centres_id) REFERENCES centres(id);

