<?php

class Book extends BaseModel
{
    public function getAllBooks()
    {
        $sql = "
    SELECT books.*,
        (
            SELECT COUNT(*)
            FROM book_copies
            WHERE book_copies.book_id = books.book_id
              AND book_copies.copy_status = 'AVAILABLE'
        ) AS available_copies
    FROM books
";
        $statement = $this->db->query($sql);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
}