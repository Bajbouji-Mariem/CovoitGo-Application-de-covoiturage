
--  Afficher les trajets avec le nom du conducteur.
select t.* ,u.name from users as u inner join trips as t on u.id_user=t.id_conducteur;

--  Compter les trajets de chaque conducteur.
select  u.name , count(id_user) as Totat_trips from users as u inner join trips as t on u.id_user=t.id_conducteur group by u.name;
--  Additionner les places réservées par trajet.
select t.*,count(r.id_trip) as Places_Reserved from Reservations as r inner join trips as t on r.id_trip=t.id_trip group by r.id_trip;
--  Modifier un prix, puis supprimer un avis.
update trips set price=150 where id_trip in (1,5);
delete from Reviews where id_review=5;

-- afficher les conducteur qui a 0 trajet ?
select * from Reservations;
select * from users;
select * from users as u left join trips t on u.id_user=t.id_conducteur
