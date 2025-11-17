<?php

class gasto
{
    private $IdPropriedade;
    private $TipoGasto;
    private $Valor;
    private $Data;
    private $Descricao;

    public function __construct($dados)
    {
        if ($dados) {
            $this->IdPropriedade = $dados['IdPropriedade'];
            $this->TipoGasto = $dados['TipoGasto'];
            $this->Valor = $dados['Valor'];
            $this->Data = $dados['Data'];
            $this->Descricao = $dados['Descricao'] ?? null;
        }
    }

    public function getIdPropriedade()
    {
        return $this->IdPropriedade;
    }
    public function getTipoGasto()
    {
        return $this->TipoGasto;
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
    public function setTipoGasto($TipoGasto)
    {
        $this->TipoGasto = $TipoGasto;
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
