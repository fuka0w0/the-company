<?php
require_once "Database.php";

class User extends Database
{

    public function store($request)
    {
        $first_name = $request['first_name'];
        $last_name = $request['last_name'];
        $username = $request['username'];
        $password = $request['password'];

        $password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (`first_name`, `last_name`, `username`, `password`)VALUES ('$first_name','$last_name','$username','$password')";

        if ($this->conn->query($sql)) {
            header('location: ../views'); //to to index.php = login.php
            exit;
        } else {
            die('Error creating the user: ' . $this->conn->error);
        }
    }

    public function login($request)
    {
        $username = $request['username'];
        $password = $request['password'];

        $sql = "SELECT * FROM users WHERE username = '$username'";

        $result = $this->conn->query($sql);

        #check the username exit
        if ($result->num_rows == 1) {
            #check if the password is correct
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                // ---SESSION---
                session_start();

                $_SESSION['id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['full_name'] = $user['first_name'] . " " . $user['last_name'];

                header('location: ../views/dashboard.php');
                exit;
            } else{
                die('Incorrect password'); 
            } 
        } else {
            die('Username not found.');
        }
    }

    public function logout()
    {
        session_start();
        session_unset();
        session_destroy();

        header("location: ../views"); //go to index.php
        exit;
    }

    public function getAllUsers()
    {
        $sql = "SELECT * FROM users";

        if ($result = $this->conn->query($sql)) {
            return $result;
        } else {
            die("Error retrieving all users: " . $this->conn->error);
        }
    }

    public function getUser()
    {
        $id = $_SESSION['id'];

        $sql = "SELECT * FROM users WHERE id = $id";

        if ($result = $this->conn->query($sql)) {
            return $result->fetch_assoc();
        } else {
            die('Error retrieving the user: ' . $this->conn->error);
        }
    }

    public function update($request, $files)
    {
        session_start();
        $id = $_SESSION['id'];
        $first_name = $request['first_name'];
        $last_name = $request['last_name'];
        $username = $request['username'];
        $photo = $files['photo']['name'];
        $photo_tmp = $files['photo']['tmp_name'];

        $sql = "UPDATE users SET first_name = '$first_name', last_name = '$last_name', username = '$username' WHERE id = $id";

        if ($this->conn->query($sql)) {
            $SESSION['username'] = $username;
            $SESSION['full_name'] = "$first_name $last_name";

            # if the user uploaded a photo
            if ($photo) {
                $sql = "UPDATE users SET photo = '$photo' WHERE id = $id";
                $destination = "../assets/images/$photo";

                if ($this->conn->query($sql)) {
                    // move the image from temporary storage to the destination
                    if (move_uploaded_file($photo_tmp, $destination)) {
                        header('location: ../views/dashboard.php');
                        exit;
                    } else {
                        die('Error moving the photo');
                    }
                } else {
                    die('Error uploading the photo:' . $this->conn->error);
                }
            }

            header('location: ../views/dashboard.php');
            exit;
        } else {
            die('Error update the user: ' . $this->conn->error);
        }
    }
    // This function is used to delete and log out the user.
    public function delete()
    {
        session_start();
        $id = $_SESSION['id'];

        $sql = "DELETE FROM users WHERE id=$id";

        if ($this->conn->query($sql)) {
            $this->logout();
            // Call the logout() function.
        } else {
            die('Error deleting your account: ' . $this->conn->error);
        }
    }
}
