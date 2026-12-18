CREATE TRIGGER IF NOT EXISTS reservation_refuser_chevauchement
BEFORE INSERT ON reservation
FOR EACH ROW
WHEN NEW.statut = 'CONFIRMEE' AND EXISTS (
    SELECT 1
    FROM reservation AS r
    WHERE r.id_bungalow = NEW.id_bungalow
      AND r.statut = 'CONFIRMEE'
      AND r.arrivee < NEW.depart
      AND r.depart > NEW.arrivee
)
BEGIN
    SELECT RAISE(ABORT, 'CHEVAUCHEMENT');
END;

-- À exécuter séparément sur une base de démonstration neuve après avoir chargé
-- le déclencheur. Les deux INSERT sont directs et concernent le même bungalow.
-- BEGIN;
-- INSERT INTO reservation
--   (id_bungalow, nom_client, email, arrivee, depart, adultes, net, taxe, verse, cree_le)
-- VALUES (1, 'Essai 1', 'bonus1@exemple.mg', '2027-04-10', '2027-04-13',
--         2, 360000, 12000, 108000, '2026-12-18');
-- INSERT INTO reservation
--   (id_bungalow, nom_client, email, arrivee, depart, adultes, net, taxe, verse, cree_le)
-- VALUES (1, 'Essai 2', 'bonus2@exemple.mg', '2027-04-12', '2027-04-15',
--         2, 360000, 12000, 108000, '2026-12-18');
-- Le premier INSERT réussit. Le second renvoie CHEVAUCHEMENT.
-- ROLLBACK;
