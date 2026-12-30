<?php

class Category extends BaseModel
{
    public function all()
    {
        $statement = $this->db->query(
            'SELECT category_id, category_name FROM categories ORDER BY category_name'
        );

        return $statement->fetchAll();
    }
}
