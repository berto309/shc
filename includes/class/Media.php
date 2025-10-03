<?php 

// require '../../includes/class/Builder.php';
class Media {

   protected $mediaPath =  __DIR__ .'../../../../../media/';
   protected $baseUrl;
   public function __construct(protected $db){}
    
    public function create($data) {
     
        $sql = "INSERT INTO media (model_type, model_id, collection_name, file_name, mime_type, size) VALUES (:model_type, :model_id, :collection_name, :file_name, :mime_type, :size)";
        $this->db->query($sql, $data);
        return $this->db->lastInsertId();
    }

    protected function hashCollectionName($collectionName) {
        return hash('sha256', $collectionName);
    }

    public function upload($file, $modelType, $modelId, $collectionName) {
       

        $hashedCollectionName = $this->hashCollectionName($collectionName);
        $uploadDir = $this->mediaPath . $hashedCollectionName;

        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = uniqid() . '_' . basename($file['name']);
        $filePath = $uploadDir . '/' . $fileName;
        $mimeType = $file['type'];
        $size = $file['size'];

        if (move_uploaded_file($file['tmp_name'], $filePath)) {
            $data = [
                'model_type' => $modelType,
                'model_id' => $modelId,
                'collection_name' => $hashedCollectionName,
                'file_name' => $fileName,
                'mime_type' => $mimeType,
                'size' => $size,
            ];

            $this->create($data); 

            return $filePath;
        }

        throw new \Exception("File upload failed to $collectionName folder.");
    }


    public function getAll() {
        $sql = "SELECT * FROM media";
        return $this->db->query($sql)->fetchAll();
    }

    public function getCollection($modelType, $modelId, $collectionName) {
       
        $hashedCollectionName = $this->hashCollectionName($collectionName);
           
        $sql = "SELECT * FROM media WHERE model_type = :model_type AND model_id = :model_id AND collection_name = :collection_name";
        $params = [
            ':model_type' => $modelType,
            ':model_id' => $modelId,
            ':collection_name' => $hashedCollectionName,
        ];
        return $this->db->query($sql, $params)->fetchAll();
    }

    public function getFileData(string $field): array
    {
        
        $tmpName = $_FILES[$field]['tmp_name'];
                                
        return  [
            'name' => $_FILES[$field]['name'],
            'type' => $_FILES[$field]['type'],
            'tmp_name' => $tmpName,
            'error' => $_FILES[$field]['error'],
            'size' => $_FILES[$field]['size']
        ];
    }

    public function getById($id) {
        $sql = "SELECT * FROM media WHERE id = :id";
        $params = [':id' => $id];
        return $this->db->query($sql, $params)->fetch();
    }


    public function deleteById($id) {
        $sql = "DELETE FROM media WHERE id = :id";
        $params = [':id' => $id];
        $this->db->query($sql, $params);
    }

    public function deleteCollection($modelType, $modelId, $collectionName) {
        $sql = "DELETE FROM media WHERE model_type = :model_type AND model_id = :model_id AND collection_name = :collection_name";
        $params = [
            ':model_type' => $modelType,
            ':model_id' => $modelId,
            ':collection_name' => $collectionName,
        ];
        $this->db->query($sql, $params);
    }

    public function deleteAll() {
        $sql = "DELETE FROM media";
        $this->db->query($sql);
    }

    public function getMediaUrl($mediaItem) {
        return $this->mediaPath . $mediaItem['collection_name'] . '/' . $mediaItem['file_name'];
    }

}
