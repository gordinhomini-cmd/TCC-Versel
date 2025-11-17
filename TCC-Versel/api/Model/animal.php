<?php
class animal
{
    private $IdAnimal;
    private $IdLote;
    private $NumBrinco;
    private $Tipo;
    private $idPeso;
    private $Status;

    public function __construct($dados)
    {
        $this->IdAnimal = $dados['IdAnimal'] ?? null;
        $this->IdLote = $dados['IdLote'];
        $this->NumBrinco = $dados['NumBrinco'];
        $this->Tipo = $dados['Tipo'];
        $this->idPeso = $dados['idPeso'] ? $dados['idPeso'] : null;
        $this->Status = $dados['Status'];
    }

    public function getIdAnimal()
    {
        return $this->IdAnimal;
    }
    public function getIdLote()
    {
        return $this->IdLote;
    }
    public function getNumBrinco()
    {
        return $this->NumBrinco;
    }
    public function getTipo()
    {
        return $this->Tipo;
    }
    public function getIdPeso()
    {
        return $this->idPeso;
    }
    public function getStatus()
    {
        return $this->Status;
    }
    public function setIdAnimal($IdAnimal)
    {
        $this->IdAnimal = $IdAnimal;
    }
    public function setIdLote($IdLote)
    {
        $this->IdLote = $IdLote;
    }
    public function setNumBrinco($NumBrinco)
    {
        $this->NumBrinco = $NumBrinco;
    }
    public function setTipo($Tipo)
    {
        $this->Tipo = $Tipo;
    }
    public function setIdPeso($idPeso)
    {
        $this->idPeso = $idPeso;
    }
    public function setStatus($Status)
    {
        $this->Status = $Status;
    }
}
