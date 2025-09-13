<?php
class Dependent extends Model {
    public function employee() {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}

?>