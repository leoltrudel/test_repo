<?php

class AddStuff {
    private $input1;
    private $input2;
    private $input3;
    private $input4;

    public function __construct($input1, $input2, $input3, $input4) {
        $this->input1 = $input1;
        $this->input2 = $input2;
        $this->input3 = $input3;
        $this->input4 = $input4;
    }

    public function output() {
        if(empty($this->input1) && empty($this->input2) && empty($this->input3) && empty($this->input4)) {
            echo "please enter something";
        } else {
            $add = $input1 + $input2 + $input3 + $input4;
            return $add;
        }
    } 
}

$sumUp = new AddStuff(1,1,1,1);
//sumUp = output();