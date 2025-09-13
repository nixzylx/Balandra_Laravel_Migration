<?php
class Region extends Model {
    public function countries() {
        return $this->hasMany(Country::class, 'region_id');
    }
}

?>