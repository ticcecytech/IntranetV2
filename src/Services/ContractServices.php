<?php

namespace App\Services;

use App\Entity\ContractCatalog;
use App\Entity\Contracts;
use App\Entity\Employee;
use App\Entity\EmployeeTeacherDisciplinaryField;
use App\Entity\EmployeeTeacherPosition;
use App\Entity\PersonPropertiesCatalog;
use App\Entity\User;
use App\Repository\ContractsRepository;
use DateTime;
use DateTimeZone;
use Doctrine\ORM\EntityManagerInterface;
use Dompdf\Dompdf;
use Dompdf\Options;
use Exception;
use Symfony\Component\HttpFoundation\JsonResponse;
use Twig\Environment;
use NumberToWords\NumberToWords;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;


class ContractServices
{
    private $contractsRepository;
    private EntityManagerInterface $entityManager;
    private $convertImageToBase64;
    private $environment;
    private $userSignatureDirectory;


    public function __construct(ContractsRepository $contractsRepository, EntityManagerInterface $entityManager, ConvertImageToBase64 $convertImageToBase64, Environment $environment, $userSignatureDirectory)
    {
        $this->contractsRepository = $contractsRepository;
        $this->entityManager = $entityManager;
        $this->convertImageToBase64 = $convertImageToBase64;
        $this->environment = $environment;
        $this->userSignatureDirectory = $userSignatureDirectory;

    }

    /**
     * @throws Exception
     */
    public function generateContract($isForCheck, $listTeachersArray, $signersArray, $contractTypeId, $contractStartDate, $contractEndDate, $disciplinaryFieldId, $userId, $employeeId): JsonResponse
    {
        try {
            $contract = $this->addContract($isForCheck, $listTeachersArray, $signersArray, $contractTypeId, $contractStartDate, $contractEndDate, $disciplinaryFieldId, $userId, $employeeId);
            $signersResult = is_array($contract->getSigners()) ? $this->setSignersArray($contract->getSigners()) : null;
            $employeeTeacherPositionsHtml = is_array($contract->getTeacherPositions()) ? $this->setHtmlEmployeeTeacherPositions($contract->getTeacherPositions()) : null;
            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Arial');
            $pdfOptions->setIsRemoteEnabled(true);
            $dompdf = new Dompdf($pdfOptions);
            $html = $this->environment->render('contracts_template/index.html.twig', [
                'contract_catalog_content' => $contract->getContractCatalog()->getContent(),
                'employee' => $contract->getEmployee(),
                'keys' => $this->entityManager->getRepository(PersonPropertiesCatalog::class)->findAll(),
                'signers' => $signersResult,
                'contract' => $contract,
                'html_teacher_positions' => $employeeTeacherPositionsHtml
            ]);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('letter');
            $dompdf->render();
            $dompdf->output();
            ob_end_clean();
            $dompdf->stream('CONTRATO-' . $contract->getEmployee()->getName() . " " . $contract->getEmployee()->getLastname() . " - " . uniqid() . ".pdf", [
                "Attachment" => true
            ]);
            return new JsonResponse(array(
                'status' => 'Ok',
                'message' => 'document',
                'result' => $dompdf
            ));
        } catch (Exception $exception) {
            return new JsonResponse(array(
                'status' => 'Bad',
                'message' => $exception->getMessage(),
                'result' => false
            ));
        }
    }

    /**
     * @throws SyntaxError
     * @throws RuntimeError
     * @throws LoaderError
     */
    public function generateDownloadContract($contract): Dompdf
    {
        $signersResult = null;
        $employeeTeacherPositionsHtml = null;
        if (is_array($contract->getSigners())) {
            $signersResult =  $this->setSignersArray($contract->getSigners());
        }
        if (is_array($contract->getTeacherPositions())) {
            $employeeTeacherPositionsHtml = $this->setHtmlEmployeeTeacherPositions($contract->getTeacherPositions());
        }

        $pdfOptions = new Options();
        $pdfOptions->set('defaultFont', 'Arial');
        $pdfOptions->setIsRemoteEnabled(true);
        $dompdf = new Dompdf($pdfOptions);
        $html = $this->environment->render('contracts_template/index.html.twig', [
            'contract_catalog_content' => $contract->getContractCatalog()->getContent(),
            'employee' => $contract->getEmployee(),
            'keys' => $this->entityManager->getRepository(PersonPropertiesCatalog::class)->findAll(),
            'signers' => $signersResult,
            'contract' => $contract,
            'html_teacher_positions' => $employeeTeacherPositionsHtml
        ]);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('letter');
        $dompdf->render();
        $dompdf->output();
        ob_end_clean();
        $dompdf->stream('CONTRATO-' . $contract->getEmployee()->getName() . " " . $contract->getEmployee()->getLastname() . " - " . uniqid() . ".pdf", [
            "Attachment" => true
        ]);
        return $dompdf;
    }

    /**
     * @throws Exception
     */
    public function addContract($isForCheck, $listTeachersArray, $signersArray, $contractTypeId, $contractStartDate, $contractEndDate, $disciplinaryFieldId, $userId, $employeeId): Contracts
    {
        $employee = $this->entityManager->getRepository(Employee::class)->findOneBy(['id' => $employeeId]);
        $currentDateTime = new DateTime("now", new DateTimeZone("America/Chihuahua"));
        $contract = new Contracts();
        $contract->setActive(1);
        $contract->setIsProcessed(1);
        $contract->setStatus('En firmas...');
        $contract->setTeacherPositions(!is_null($listTeachersArray) ? $listTeachersArray : null);
        $contract->setSigners(!is_null($signersArray) ? $signersArray : null);
        $contract->setContractCatalog($this->entityManager->getRepository(ContractCatalog::class)->findOneBy(['id' => $contractTypeId]));
        $contract->setDeterminatedContractStartDate($contractStartDate ? new DateTime($contractStartDate) : null);
        $contract->setDeterminatedContractEndDate($contractEndDate ? new DateTime($contractEndDate) : null);
        $contract->setTeacherDisciplinaryField($disciplinaryFieldId ? $this->entityManager->getRepository(EmployeeTeacherDisciplinaryField::class)->findOneBy(['id' => $disciplinaryFieldId]) : null);
        $contract->setCurrentSigner($this->entityManager->getRepository(User::class)->findOneBy(['id' => $userId]));
        $contract->setEmployee($employee);
        $contract->setStartDate($currentDateTime);
        $contract->setDuration($this->setContractDuration($contractStartDate, $contractEndDate));
        $contract->setHoursSummation($listTeachersArray ? $this->setContractHoursSummation($listTeachersArray) : null);
        $contract->setEmployeeSalary($this->setContractEmployeeSalary($employee, $listTeachersArray));
        $contract->setEmployeeSalaryLetter($this->setContractEmployeeSalaryLetter($employee, $listTeachersArray));
        if ($isForCheck === 'true') {
            return $contract;
        }
        $this->contractsRepository->add($contract, true);
        return $contract;
    }

    public function getUserSignatureDirectory()
    {
        return $this->userSignatureDirectory;
    }

    public function setContractDuration($startDeterminatedDate, $endDeterminatedDate): ?string
    {
        $duration = null;

        $diff = abs(strtotime($endDeterminatedDate) - strtotime($startDeterminatedDate));
        $years = floor($diff / (365*60*60*24));
        $months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));
        $days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24));
        if (!is_null($diff)) {
            $duration = $years . " años, con " . $months . " meses, con " . $days . " días.";
        }

        return $duration;
    }

    public function setContractHoursSummation(? array $listTeacherHoursArray)
    {
        $hoursSummation = 0;

        foreach ($listTeacherHoursArray as $item) {
            $hoursSummation = $hoursSummation + $item["quantityHours"];
        }

        return $hoursSummation;
    }

    public function setContractEmployeeSalary($employee,? array $listTeacherHoursArray)
    {
        $salary = 0.00;
        if ($employee->getJobPosition()->getType() !== 'Docente') {
            $salary = $employee->getJobPosition()->getSalary();
        } else {
            foreach ($listTeacherHoursArray as $item) {
                $salary = $salary + ($item["quantityHours"] * $item["hourlyWage"]);
            }
        }

        return $salary;
    }

    public function setContractEmployeeSalaryLetter($employee,? array $listTeacherHoursArray): string
    {
        $amount = $this->setContractEmployeeSalary($employee, $listTeacherHoursArray) * 100;
        return NumberToWords::transformCurrency('es', $amount, 'MXN');
    }

    public function setSignersArray(? array $signersArray)
    {
        $signersResult = [];
        foreach ($signersArray as $signer) {
            if ($signer["signed"] == "true") {
                $signerUser = $this->entityManager->getRepository(User::class)->findOneBy(['id' => $signer["user_id"]]);
                $absolutePath = $this->getUserSignatureDirectory() . '/' . $signerUser->getSignatureDocument();
                $image = $this->convertImageToBase64->convertImage($absolutePath);
                $signersResult[] = [
                    'complete_name' => $signerUser->getEmployee()->getName() . " " . $signerUser->getEmployee()->getLastname() . " " . $signerUser->getEmployee()->getMlastname(),
                    'sign_image' => $image
                ];
            }
        }
        return $signersResult;
    }

    public function setHtmlEmployeeTeacherPositions(? array $teacherPositions)
    {
        $html = "<div class='table-responsive'>";
        $html .= "<table class='table table-striped'>";
        $html .= "<thead>";
        $html .= "<tr>";
        $html .= "<th scope='col'>Plaza</th>";
        $html .= "<th scope='col'>Hora</th>";
        $html .= "<th scope='col'>$ (H/S/M)</th>";
        $html .= "<th scope='col'>Cantidad de horas</th>";
        $html .= "</tr>";
        $html .= "</thead>";
        $html .= "<tbody>";
        foreach ($teacherPositions as $item) {
            $employeeTeacherPosition = $this->entityManager->getRepository(EmployeeTeacherPosition::class)->findOneBy(['id' => $item["positionId"]]);
            $html .= "<tr>";
            $html .= "<td scope='row'>" . $employeeTeacherPosition->getName() . "</td>";
            $html .= "<td scope='row'>" . $employeeTeacherPosition->getJobPosition()->getName() . "</td>";
            $html .= "<td scope='row'>" . $item["hourlyWage"] . "</td>";
            $html .= "<td scope='row'>" . $item["quantityHours"] . "</td>";
            $html .= "</tr>";
        }
        $html .= "</tbody>";
        $html .= "</table>";
        $html .= "</div>";
        return $html;
    }
}