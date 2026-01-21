<?php


    require_once "Database.php";

    class Users extends Database
    {
        

        public function register($name, $email, $password)
        {
            $email = $this->mysql->real_escape_string($email);
            $password = $this->mysql->real_escape_string($password);

            if($this->emailExists($email))
            {
                die ("Ovaj mejl je vec registrovan.");
            }else
            {
                $stmt = $this->mysql->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
   
            }
    

            if ($stmt) 
            {
                $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

                $stmt->bind_param("sss", $name, $email, $hashedPassword);

        
                if ($stmt->execute())
                {
                    echo "Uspesno ste se registrovali.";
                }else
                {
                    echo "Došlo je do greške: ";
                }

        
                $stmt->close();
            }else
            {
                echo "Greška."; 
            }
        }

        public function login($email, $password)
        {
            $email = $this->mysql->real_escape_string($email);
            $password = $this->mysql->real_escape_string($password);

            $stmt = $this-> mysql->prepare("SELECT * FROM users WHERE email = ?");

            if($stmt)
            {
                $stmt ->bind_param("s", $email);
                $stmt ->execute();
                $result = $stmt->get_result();

                if($result ->num_rows == 1)
                {
                    $user = $result-> fetch_assoc();

                    if(password_verify($password, $user['password']))
                    {
                        if (session_status() == PHP_SESSION_NONE) 
                        {
                            session_start();
                        }


                            $_SESSION['user_id'] = $user['id'];
                            $_SESSION['user_name'] = $user['name'];
                            $_SESSION['user_email'] = $user['email'];

                            return true;

                    }else
                    {
                        return "Pogresna lozinka";
                    }
                }else
                {
                    return "Korisnik sa ovim mejlom postoji.";
                }
            } else
            {
                return "Greska: ";
            }
        }

        public function checkSession()
        {
            if (session_status() == PHP_SESSION_NONE) {
                session_start();
            }
    
            if (isset($_SESSION['user_id'])) {
                return true; //session is active
            }
    
            return false; 
        }


        public function logout()
        {
            if (session_status() == PHP_SESSION_NONE) {
                session_start();
            }

            session_unset(); 
            session_destroy(); 
        }



        public function emailExists($email)
        {
            $email = $this->mysql->real_escape_string($email);
            
            $stmt = $this->mysql->prepare("SELECT * FROM users WHERE email = ?");

           
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();

            return $stmt->num_rows > 0;
        }
    
}
?>