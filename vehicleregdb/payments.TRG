TYPE=TRIGGERS
triggers='CREATE DEFINER=`root`@`localhost` TRIGGER update_payment_status\nAFTER INSERT ON payments\nFOR EACH ROW\nUPDATE registrations\nSET payment_status = \'Paid\'\nWHERE registration_id = NEW.registration_id'
sql_modes=1098907648
definers='root@localhost'
client_cs_names='utf8mb4'
connection_cl_names='utf8mb4_unicode_ci'
db_cl_names='utf8mb4_general_ci'
created=1771916627037124
