<?php 
class Estudante{

    private $conn;
    private $table = "estudantes"; //nome da tabela no MYSQL

    public function __construct($db){
        $this -> conn = $db; //conn= instancia o banco de dados
    }

    //listar toos os estudantes(READ)
    public function buscarTodos(){
        $query = "SELECT * FROM" . $this->table. "ORDER BY nome ASC"; //ASC: ordem alfabética
        $stmt = $this->conn->prepare($query); //prepara a consulta SQL
        $stmt->execute(); //executa a consulta SQL
        return $stmt->fecthAll(PDO::FETCH_ASSOC);
    }

    //Salvar novo estudante (CREATE)

    public function salvar($dados){
        $query = "INSERT INTO" . $this->table. "(nome, email, matricula) VALUES (:nome, :email, :matricula)";
        //: serve para a segurança do banco de dados
        $stmt = $this->conn->prepare($query);

        //blindar SQL
        $stnt = bindParam(':nome', $dados['nome']);
        $stnt = bindParam(':email', $dados['email']);
        $stnt = bindParam(':matricula', $dados['matricula']);

        return $stmt->execute();
    }
}

?>  