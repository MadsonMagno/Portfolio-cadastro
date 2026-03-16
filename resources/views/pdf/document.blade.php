<!DOCTYPE html>

<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Termo de Consentimento para Tratamento de Dados Pessoais</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 10px;
            font-size: 10px;
        }
        h1, h2 {
            text-align: left;
            font-size: 12px;
        }
        p {
            text-align: justify;
        }
        .clause-title {
            font-weight: bold;
        }
        .signature-section {
            /* margin-top: 20px; */
        }
        .signature-line {
            border-top: 1px solid #000;
            width: 100%;
            margin-top: 10px;
        }
        .signature-space {
            border: 1px solid #000;
            width: 9.1cm;
            height: 2.89cm;
            margin-left: 40px;
            margin-top: 40px;

        }
        .signature-name {
            text-align: center;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <h1 style="text-align: center">TERMO DE CONSENTIMENTO PARA O TRATAMENTO DE DADOS PESSOAIS NO SISTEMA DE PRONTUÁRIO DIGITAL</h1>
    <p>
        Por meio do presente documento, eu <strong>{{$NM_PRESTADOR ?? '___________________________________'}}</strong>, aqui denominado(a) como TITULAR DOS DADOS, inscrito(a) no CPF sob o nº <strong>{{$NR_CPF_CGC ?? '______________'}}</strong>, RG nº <strong>{{$NR_DOCUMENTO ?? '______________'}}</strong>, emitido pelo órgão <strong>{{$DS_OM_IDENTIDADE ?? '______________'}}</strong>, devidamente registrado no <strong>{{$DS_CONSELHO ?? '______________'}}</strong> sob o nº <strong>{{$DS_CODIGO_CONSELHO ?? '______________'}}</strong>, portador do RQE nº <strong>______________________</strong>, venho por meio desde, autorizar que o Hospital Lago Sul S.A., aqui denominado CONTROLADOR, inscrito no CNPJ sob o nº 00.382.069/0001-27, em razão do {{$TIPO == 'PJ' ? 'contrato de prestação de serviços' : 'contrato de trabalho' }}, disponha de meus dados pessoais e dados pessoais sensíveis, de acordo com os artigos 7º e 11 da Lei nº 13.709/2018, conforme disposto neste termo.
    </p>

    <h2>CLÁUSULA PRIMEIRA – DOS DADOS PESSOAIS E DADOS PESSOAIS SENSÍVEIS A SEREM TRATADOS</h2>
    <p>
        1.1 O titular autoriza o Controlador a realizar o tratamento dos seguintes dados pessoais:
        <ul>
            <li>Nome completo;</li>
            <li>Registro do respectivo Conselho de Classe;</li>
            <li>Registro De Qualificação De Especialidade (RQE);</li>
            <li>Rubrica digitalizada;</li>
            <li>Assinatura digitalizada;</li>
            <li>Carimbo digitalizado contendo o nome e dados do Conselho de Classe e RQE;</li>
            <li>Dados biométricos.</li>
        </ul>
    </p>

    <h2>CLÁUSULA SEGUNDA – DA FINALIDADE DO TRATAMENTO DE DADOS</h2>
    <p>
        2.1. O titular autoriza o Controlador a utilizar os dados pessoais e dados pessoais sensíveis citados na CLÁUSULA PRIMEIRA para os fins de registro, acesso e utilização do sistema de prontuário digital usado pelo Controlador.<br>
        2.2. Em caso de alteração na finalidade, que esteja em desacordo com o consentimento original, o Controlador deverá comunicar o titular, que poderá revogar o consentimento, conforme previsto na cláusula sexta.
    </p>

    <h2>CLÁUSULA TERCEIRA – DO COMPARTILHAMENTO DOS DADOS</h2>
    <p>
        3.1. O Controlador está autorizado a compartilhar os dados pessoais do Titular com outros agentes de tratamento de dados para as finalidades listadas neste instrumento, desde que respeitados os princípios da boa-fé, finalidade, adequação, necessidade, livre acesso, qualidade dos dados, transparência, segurança, prevenção, não discriminação e responsabilização e prestação de contas.
    </p>

    <h2>CLÁUSULA QUARTA – DA RESPONSABILIDADE PELA SEGURANÇA DOS DADOS</h2>
    <p>
        4.1. O Controlador se responsabiliza por manter medidas de segurança, técnicas e administrativas suficientes a proteger os dados pessoais do Titular.<br>
        4.2. O Controlador se compromete, ainda, a comunicar a Autoridade Nacional de Proteção de Dados (ANPD) e ao Titular de dados caso ocorra algum incidente de Segurança que possa acarretar risco ou dano relevante, conforme disposto no art. 48 da Lei 13.709/2018.
    </p>

    <h2>CLÁUSULA QUINTA – DO TÉRMINO DO TRATAMENTO DE DADOS</h2>
    <p>
        5.1. Ao Controlador é permitido manter e utilizar os dados pessoais do Titular durante todo o período contratualmente firmado para as finalidades relacionadas neste termo e, ainda, após o término da contratação para cumprimento de obrigação legal ou imposição de órgãos de fiscalização, nos termos do art. 16 da Lei 13.709/2018.
    </p>

    <h2>CLÁUSULA SEXTA – DO DIREITO DE REVOGAÇÃO DO CONSENTIMENTO</h2>
    <p>
        6.1. O Titular poderá revogar seu consentimento, a qualquer tempo, por e-mail ou por carta escrita, conforme o artigo 8°, § 5°, combinado com o art. 16 e art. 18, inciso VI, todos da Lei n° 13.709/2018.<br>
        6.2. O Titular fica ciente de que o Controlador poderá permanecer utilizando os dados para as seguintes finalidades:
        <ul>
            <li>Para cumprimento de obrigações decorrentes do contrato de prestação de serviços, inclusive após seu término;</li>
            <li>Para cumprimento, pelo Controlador, de obrigações impostas por órgãos de fiscalização;</li>
            <li>Para o exercício regular de direitos em processo judicial, administrativo ou arbitral;</li>
            <li>Para a proteção da vida ou da incolumidade física do titular ou de terceiros;</li>
            <li>Para a tutela da saúde, exclusivamente, em procedimento realizado por profissionais de saúde, serviços de saúde ou autoridade sanitária;</li>
            <li>Quando necessário para atender aos interesses legítimos do controlador ou de terceiros, exceto no caso de prevalecerem direitos e liberdades fundamentais do titular que exijam a proteção dos dados pessoais.</li>
        </ul>
    </p>

    <h2>CLÁUSULA SÉTIMA – DA PENALIDADE PELO VAZAMENTO DE DADOS OU ACESSOS NÃO AUTORIZADOS</h2>
    <p>
        7.1. As partes poderão entrar em acordo quanto aos eventuais danos causados, caso exista o vazamento de dados pessoais ou acessos não autorizados e, caso não haja acordo, o Controlador tem ciência de que estará sujeito às penalidades previstas no art. 52 da Lei 13.709/2018.
    </p>

    <p style="text-align: right">
        Brasília/DF, {{Carbon\Carbon::now()->locale('pt_BR')->isoFormat('D [de] MMMM [de] YYYY')}}.
    </p>

    <div class="signature-section">
        <div class="signature-space "></div>
        <div class="signature-line "></div>
        <p class="signature-name">{{$NM_PRESTADOR ?? 'NOME DO TITULAR E ASSINATURA'}}</p>
    </div>
</body>
</html>
