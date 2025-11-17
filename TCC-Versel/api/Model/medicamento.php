<?php

class medicamento
{
    private $Tipo;
    private $Nome;
    private $DosePadrao;
    private $Unidade;
    private $ReferenciaPeso;

    public function __construct($dados)
    {
        $this->Tipo = $dados['Tipo'];
        $this->Nome = $dados['Nome'];
        $this->DosePadrao = $dados['DosePadrao'];
        $this->Unidade = $dados['Unidade'];
        $this->ReferenciaPeso = $dados['ReferenciaPeso'];
    }


    public function getTipo()
    {
        return $this->Tipo;
    }

    public function getNome()
    {
        return $this->Nome;
    }

    public function getDosePadrao()
    {
        return $this->DosePadrao;
    }

    public function getUnidade()
    {
        return $this->Unidade;
    }

    public function getReferenciaPeso()
    {
        return $this->ReferenciaPeso;
    }

    public function setTipo($Tipo)
    {
        $this->Tipo = $Tipo;
    }

    public function setNome($Nome)
    {
        $this->Nome = $Nome;
    }

    public function setDosePadrao($DosePadrao)
    {
        $this->DosePadrao = $DosePadrao;
    }

    public function setUnidade($Unidade)
    {
        $this->Unidade = $Unidade;
    }

    public function setReferenciaPeso($ReferenciaPeso)
    {
        $this->ReferenciaPeso = $ReferenciaPeso;
    }
}
