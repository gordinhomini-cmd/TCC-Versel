<?php

class receita
{
    private $IdPropriedade;
    private $TipoReceita;
    private $Valor;
    private $Data;
    private $Descricao;

    public function __construct($dados)
    {
        if ($dados) {
            $this->IdPropriedade = $dados['IdPropriedade'];
            $this->TipoReceita = $dados['TipoReceita'];
            $this->Valor = $dados['Valor'];
            $this->Data = $dados['Data'];
            $this->Descricao = $dados['Descricao'] ?? null;
        }
    }

    public function getIdPropriedade()
    {
        return $this->IdPropriedade;
    }
    public function getTipoReceita()
    {
        return $this->TipoReceita;
    }
    public function getValor()
    {
        return $this->Valor;
    }
    public function getData()
    {
        return $this->Data;
    }
    public function getDescricao()
    {
        return $this->Descricao;
    }

    public function setIdPropriedade($IdPropriedade)
    {
        $this->IdPropriedade = $IdPropriedade;
    }
    public function setTipoReceita($TipoReceita)
    {
        $this->TipoReceita = $TipoReceita;
    }
    public function setValor($Valor)
    {
        $this->Valor = $Valor;
    }
    public function setData($Data)
    {
        $this->Data = $Data;
    }
    public function setDescricao($Descricao)
    {
        $this->Descricao = $Descricao;
    }
}
