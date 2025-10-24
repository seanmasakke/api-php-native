<?php
class UserController {
    private $users = [
        ["id" => 1, "name" => "Admin"],
        ["id" => 2, "name" => "Novi"]
    ];

    public function index() {
        return json_encode(["success" => true, "data" => $this->users]);
    }

    public function show($id) {
        $user = null;
        foreach ($this->users as $u) {
            if ($u["id"] == $id) {
                $user = $u;
                break;
            }
        }
        if ($user) {
            return json_encode(["success" => true, "data" => $user]);
        } else {
            return json_encode(["success" => false, "message" => "User not found"]);
        }
    }
}
