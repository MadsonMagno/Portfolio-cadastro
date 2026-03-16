<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Http\Request;
use App\Models\Pedido;
use PDO;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf as  PDF;



class Remember extends Component
{

    public $numero;
    public $conselho;
    public $prestador;
    public $tipo;

    public $options = [
        2 => 'COREN',
        3 => 'CRF',
        4 => 'CREFITO',
        5 => 'CRO',
        6 => 'CRA',
        7 => 'CRFA',
        8 => 'CRN',
        9 => 'CRP',
        10 => 'CRMV',
        11 => 'OBA',
        12 => 'CRESS',
        13 => 'CRC',
        14 => 'CORECON',
        15 => 'CREA',
        16 => 'CRQ',
        17 => 'CRBM',
        18 => 'CRAS',
        19 => 'CREI',
        20 => 'CRSS',
        21 => 'CRTR',
        22 => 'CRBIO',
        24 => 'CGES',
        25 => 'ADMBS',
        26 => 'CREF'
    ];


    public function render()
    {

        $pedidos = Pedido::where('usuario', Auth::user()->name)->get();

        return view('livewire.remember', compact('pedidos'));
    }


    public function salvarPedido(){

        // $ppessoa = $this->totvs_query("select * from ppessoa where REGPROFISSIONAL =  '2062690'");

        // dd($ppessoa);

        $prestador = $this->mv_query("SELECT p.*, c.ds_conselho FROM prestador p inner join conselho c on p.cd_conselho = c.cd_conselho  WHERE p.cd_conselho = $this->conselho and p.ds_codigo_conselho = '$this->numero'");

        // dd($prestador);

        $ppessoa = $this->totvs_query("select * from ppessoa where REGPROFISSIONAL =  '$this->numero'");

        if(count($prestador)){

            $prestador[0]['TIPO'] = $this->tipo;

            if(!$prestador[0]['NR_DOCUMENTO'] and $this->tipo != 'PJ'){
                $cpf = $prestador[0]['NR_CPF_CGC'];
                $ppessoa = $this->totvs_query("select * from ppessoa where cpf =  '$cpf'");



                if($ppessoa){
                    $prestador[0]['NR_DOCUMENTO'] = $ppessoa[0]['CARTIDENTIDADE'];
                    $prestador[0]['DS_OM_IDENTIDADE'] = $ppessoa[0]['ORGEMISSORIDENT'] . ' - ' .$ppessoa[0]['UFCARTIDENT'];

                }

            }

            // Salvar o pedido no banco de dados
            Pedido::create([
                'ip' => request()->ip(),
                'usuario' => auth()->user()->name,
                'pedido' => $this->numero,
                'paciente' => $this->anonimizarNome($prestador[0]['NM_PRESTADOR']),
                'prestador' => json_encode($prestador[0])
                ]);

                // Limpar o campo do pedido após salvar
                $this->numero = '';

        }else if(count($ppessoa)){

            $prestador = $ppessoa;

            $prestador[0]['TIPO'] = $this->tipo;
            $prestador[0]['NM_PRESTADOR'] = $ppessoa[0]['NOME'];
            $prestador[0]['NR_CPF_CGC'] = $ppessoa[0]['CPF'];
            $prestador[0]['NR_DOCUMENTO'] = $ppessoa[0]['CARTIDENTIDADE'];
            $prestador[0]['DS_OM_IDENTIDADE'] =  $ppessoa[0]['ORGEMISSORIDENT'] . ' - ' .$ppessoa[0]['UFCARTIDENT'];
            $prestador[0]['DS_CONSELHO'] = $this->options[$this->conselho];
            $prestador[0]['DS_CODIGO_CONSELHO'] = $this->numero;


            // Salvar o pedido no banco de dados
            Pedido::create([
                'ip' => request()->ip(),
                'usuario' => auth()->user()->name,
                'pedido' => $this->numero,
                'paciente' => $this->anonimizarNome($prestador[0]['NM_PRESTADOR']),
                'prestador' => json_encode($prestador[0])
                ]);

                // Limpar o campo do pedido após salvar
                $this->numero = '';



        }else{

            $this->numero = '';
            $this->dispatchBrowserEvent('message');

        }



    }

    public function downloadPdf($id)
    {

        $p = Pedido::find($id);

        $p2 = json_decode($p->prestador);


        // Dados que você quer passar para a view do PDF
        $data = collect($p2)->toArray();

        // dd($data);

        // Renderiza a view como HTML
        $pdf = PDF::loadView('pdf.document', $data)->output();

        // Faz o download do PDF
        return response()->streamDownload(
            fn() => print($pdf),'Termo_Consentimento.pdf'
        );
    }


    public function mv_execute($pedido) {

        $sql = "UPDATE IDCE.RS_HIS_PEDIDOS_OUT t
        SET TP_INTEGRACAO = 'A'
         WHERE T.ID_EXAME_PEDIDO IN
               (SELECT ID_EXAME_PEDIDO
                  FROM IDCE.RS_LAU_EXAME_PEDIDO
                 WHERE CD_ITEM_PEDIDO_HIS = ".$pedido.")
        ";

        $tns = "
        (DESCRIPTION =
            (ADDRESS_LIST =
              (ADDRESS = (PROTOCOL = TCP)(HOST = oda-scan.hdls.home)(PORT = 1521))
            )
            (CONNECT_DATA =
              (SERVICE_NAME = MVHTML5)
            )
          )
               ";
        $db_username = "integ_radiologia";
        $db_password = "#i5Fshbf#";
        try{
            $conn = new PDO("oci:dbname=".$tns,$db_username,$db_password);
            // $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $conn->beginTransaction();
            $stmt = $conn->prepare($sql);

            $stmt->execute();
            $conn->commit();

        }catch(PDOException $e){

            $conn->rollback();

            echo ($e->getMessage());
        }




            if($stmt){


                return $stmt;

            }else{
                return 'erro';
            }




    }

    public function mv_query($sql) {



        $tns = "
        (DESCRIPTION =
            (ADDRESS_LIST =
              (ADDRESS = (PROTOCOL = TCP)(HOST = oda-scan.hdls.home)(PORT = 1521))
            )
            (CONNECT_DATA =
              (SERVICE_NAME = MVHTML5)
            )
          )
               ";
        $db_username = "SISTEMA_FINANCEIRO";
        $db_password = "vbW2u^hD!A3v";
        try{
            $conn = new PDO("oci:dbname=".$tns.';charset=UTF8',$db_username,$db_password);

        }catch(PDOException $e){
            echo ($e->getMessage());
        }


            $stmt = $conn->query($sql);

            if($stmt){


                $row =$stmt->fetchAll(PDO::FETCH_ASSOC);

                $lista = $row;

            }else{
                $lista = null;
            }

            Return $lista;


    }

    public function anonimizarNome($nome) {

        //dd($nome);
        $nome = trim($nome);
        $nome = str_replace('  ',' ',$nome);

        if(strlen($nome)){
            $iniciais = ''; // Iniciais do nome
            $palavras = explode(' ', $nome); // Divide o nome em palavras
            foreach ($palavras as $palavra) {
                $iniciais .= substr($palavra, 0, 1); // Adiciona a primeira letra de cada palavra
                $iniciais .= str_repeat('*', strlen($palavra) - 1); // Substitui o restante da palavra por asteriscos
                $iniciais .= ' '; // Adiciona um espaço entre as iniciais
            }
            return trim($iniciais); // Remove espaços extras no início e no final
        }else{
            return $nome;
        }
    }

    public function totvs_query($sql) {



        $tns = "
        (DESCRIPTION =
            (ADDRESS_LIST =
              (ADDRESS = (PROTOCOL = TCP)(HOST = 189.126.155.135)(PORT = 1521))
            )
            (CONNECT_DATA =
              (SERVICE_NAME = CJE312_164909_R)
            )
          )
               ";
        $db_username = "CLT164909READ";
        $db_password = "hlyjr70248ASUZP@?";
        try{
            $conn = new PDO("oci:dbname=".$tns.';charset=UTF8',$db_username,$db_password);

        }catch(PDOException $e){
            echo ($e->getMessage());
        }


            $stmt = $conn->query($sql);

            if($stmt){


                $row =$stmt->fetchAll(PDO::FETCH_ASSOC);

                $lista = $row;

            }else{
                $lista = null;
            }

            Return $lista;


    }

}
