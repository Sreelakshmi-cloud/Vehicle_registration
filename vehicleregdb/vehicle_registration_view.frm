TYPE=VIEW
query=select `o`.`owner_id` AS `owner_id`,`o`.`full_name` AS `full_name`,`o`.`phone` AS `phone`,`v`.`vehicle_id` AS `vehicle_id`,`v`.`registration_no` AS `registration_no`,`v`.`vehicle_type` AS `vehicle_type`,`v`.`registration_date` AS `registration_date`,`p`.`amount` AS `amount`,`p`.`payment_date` AS `payment_date` from ((`vehicleregdb`.`owners` `o` join `vehicleregdb`.`vehicles` `v` on(`o`.`owner_id` = `v`.`owner_id`)) left join `vehicleregdb`.`payments` `p` on(`v`.`vehicle_id` = `p`.`registration_id`))
md5=c0ab8c214cefa74cd9c6b7818b4e31f8
updatable=0
algorithm=0
definer_user=root
definer_host=localhost
suid=2
with_check_option=0
timestamp=0001771707995834087
create-version=2
source=SELECT \n    o.owner_id,\n    o.full_name,\n    o.phone,\n    v.vehicle_id,\n    v.registration_no,\n    v.vehicle_type,\n    v.registration_date,\n    p.amount,\n    p.payment_date\nFROM owners o\nJOIN vehicles v ON o.owner_id = v.owner_id\nLEFT JOIN payments p ON v.vehicle_id = p.registration_id
client_cs_name=utf8mb4
connection_cl_name=utf8mb4_unicode_ci
view_body_utf8=select `o`.`owner_id` AS `owner_id`,`o`.`full_name` AS `full_name`,`o`.`phone` AS `phone`,`v`.`vehicle_id` AS `vehicle_id`,`v`.`registration_no` AS `registration_no`,`v`.`vehicle_type` AS `vehicle_type`,`v`.`registration_date` AS `registration_date`,`p`.`amount` AS `amount`,`p`.`payment_date` AS `payment_date` from ((`vehicleregdb`.`owners` `o` join `vehicleregdb`.`vehicles` `v` on(`o`.`owner_id` = `v`.`owner_id`)) left join `vehicleregdb`.`payments` `p` on(`v`.`vehicle_id` = `p`.`registration_id`))
mariadb-version=100432
