<?php

class Aluno
{
    private int $id;
	private string $nome;
	private string $nascimento;
	private string $curso;
	

    public function getId(): int {
		return $this->id;
	}
	public function getNome(): string {
		return $this->nome;
	}
	public function getNascimento(): string {
		return $this->nascimento;
	}
	public function getCurso(): string {
		return $this->curso;
	}
	

    public function setId(int $id): void {
		$this->id = $id;
	}
	public function setNome(string $nome): void {
		$this->nome = $nome;
	}
	public function setNascimento(string $nascimento): void {
		$this->nascimento = $nascimento;
	}
	public function setCurso(string $curso): void {
		$this->curso = $curso;
	}
	
}
