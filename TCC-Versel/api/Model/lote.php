<?php

class lote
{
    private $IdLote;
    private $IdPropriedade;
    private $Nome;
    private $Status;

    public function __construct($dados)
    {
        $this->IdLote = $dados['IdLote'] ?? null;
        $this->IdPropriedade = $dados['IdPropriedade'];
        $this->Nome = $dados['Nome'];
        $this->Status = $dados['Status'] ?? 'Ativo';
    }

    public function getIdLote()
    {
        return $this->IdLote;
    }
    public function getIdPropriedade()
    {
        return $this->IdPropriedade;
    }
    public function getNome()
    {
        return $this->Nome;
    }
    public function setIdLote($IdLote)
    {
        $this->IdLote = $IdLote;
    }
    public function setIdPropriedade($IdPropriedade)
    {
        $this->IdPropriedade = $IdPropriedade;
    }
    public function setNome($Nome)
    {
        $this->Nome = $Nome;
    }
    public function getStatus()
    {
        return $this->Status;
    }
    public function setStatus($Status)
    {
        $this->Status = $Status;
    }
}
