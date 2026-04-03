TYPE=VIEW
query=select `o`.`full_name` AS `full_name`,`v`.`registration_no` AS `registration_no`,`v`.`vehicle_type` AS `vehicle_type`,`v`.`brand` AS `brand`,`r`.`registration_date` AS `registration_date`,`r`.`expiry_date` AS `expiry_date`,`r`.`amount` AS `amount` from ((`vehicleregdb`.`registrations` `r` join `vehicleregdb`.`vehicles` `v` on(`r`.`vehicle_id` = `v`.`vehicle_id`)) join `vehicleregdb`.`owners` `o` on(`v`.`owner_id` = `o`.`owner_id`))
md5=b1b505aafd42b310b5769ca4bee3651c
updatable=1
algorithm=0
definer_user=root
definer_host=localhost
suid=2
with_check_option=0
timestamp=0001771916543495181
create-version=2
source=SELECT \n    o.full_name,\n    v.registration_no,\n    v.vehicle_type,\n    v.brand,\n    r.registration_date,\n    r.expiry_date,\n    r.amount\nFROM registrations r\nJOIN vehicles v ON r.vehicle_id = v.vehicle_id\nJOIN owners o ON v.owner_id = o.owner_id
client_cs_name=utf8mb4
connection_cl_name=utf8mb4_unicode_ci
view_body_utf8=select `o`.`full_name` AS `full_name`,`v`.`registration_no` AS `registration_no`,`v`.`vehicle_type` AS `vehicle_type`,`v`.`brand` AS `brand`,`r`.`registration_date` AS `registration_date`,`r`.`expiry_date` AS `expiry_date`,`r`.`amount` AS `amount` from ((`vehicleregdb`.`registrations` `r` join `vehicleregdb`.`vehicles` `v` on(`r`.`vehicle_id` = `v`.`vehicle_id`)) join `vehicleregdb`.`owners` `o` on(`v`.`owner_id` = `o`.`owner_id`))
mariadb-version=100432
