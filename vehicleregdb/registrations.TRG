TYPE=TRIGGERS
triggers='CREATE DEFINER=`root`@`localhost` TRIGGER set_expiry_date\nBEFORE INSERT ON registrations\nFOR EACH ROW\nSET NEW.expiry_date = DATE_ADD(NEW.registration_date, INTERVAL 15 YEAR)'
sql_modes=1098907648
definers='root@localhost'
client_cs_names='utf8mb4'
connection_cl_names='utf8mb4_unicode_ci'
db_cl_names='utf8mb4_general_ci'
created=1771916704730985
