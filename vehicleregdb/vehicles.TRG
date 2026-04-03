TYPE=TRIGGERS
triggers='CREATE DEFINER=`root`@`localhost` TRIGGER check_registration_date\nBEFORE INSERT ON vehicles\nFOR EACH ROW\nBEGIN\n    IF NEW.registration_date > CURDATE() THEN\n        SIGNAL SQLSTATE \'45000\'\n        SET MESSAGE_TEXT = \'Registration date cannot be in the future\';\n    END IF;\nEND'
sql_modes=1098907648
definers='root@localhost'
client_cs_names='utf8mb4'
connection_cl_names='utf8mb4_unicode_ci'
db_cl_names='utf8mb4_general_ci'
created=1771707519422177
