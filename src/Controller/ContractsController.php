<?php

namespace App\Controller;

use App\Entity\ContractCommentary;
use App\Entity\Contracts;
use App\Entity\EmployeeTeacherDisciplinaryField;
use App\Entity\EmployeeTeacherPosition;
use App\Entity\User;
use App\Form\ContractsType;
use App\Methods\GetApplicationsByProfileMethod;
use App\Repository\ContractCatalogRepository;
use App\Repository\ContractCommentaryRepository;
use App\Repository\ContractsRepository;
use App\Services\ContractServices;
use App\Services\ConvertImageToBase64;
use App\Repository\SignersCategoryRepository;
use App\Repository\UserRepository;
use App\Services\TranslateService;
use DateTime;
use DateTimeZone;
use Doctrine\ORM\EntityManagerInterface;
use ErrorException;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;


/**
 * @Route("/intranet/contracts")
 */
class ContractsController extends AbstractController
{
    private GetApplicationsByProfileMethod $applicationsByProfile;
    private UserRepository $userRepository;
    private SignersCategoryRepository $signersCategoryRepository;
    private ContractServices $contractServices;
    private EntityManagerInterface $entityManager;
    private TranslateService $translator;

    public function __construct(
        GetApplicationsByProfileMethod $applicationsByProfile,
        UserRepository $userRepository,
        SignersCategoryRepository $signersCategoryRepository,
        EntityManagerInterface $entityManager,
        ContractServices $contractServices,
        TranslateService $translator
    )
    {
        $this->applicationsByProfile = $applicationsByProfile;
        $this->userRepository = $userRepository;
        $this->signersCategoryRepository = $signersCategoryRepository;
        $this->contractServices = $contractServices;
        $this->entityManager = $entityManager;
        $this->translator = $translator;
    }

    public function setPermissions()
    {
        $this->applicationsByProfile->getAllApplicationsActiveByProfiles($this->getUser()->getId());
        $this->applicationsByProfile->getAllModulesAvailableForUser();
    }

    /**
     * @Route("/", name="app_contracts_index", methods={"GET"})
     * @throws ErrorException
     */
    public function index(ContractsRepository $contractsRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Administar Contratos")) {
                return $this->render('contracts/index.html.twig', [
                    'contracts' => $contractsRepository->findAll(),
                ]);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $this->translator->translate($e->getMessage())]);
        }
    }

    /**
     * @Route("/show/signer/pendigs", name="app_signer_contracts_index", methods={"GET"})
     * @throws ErrorException
     */
    public function signer(ContractsRepository $contractsRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Firmar Contratos")) {
                $contracts = $contractsRepository->findBy(['Status' => 'En firmas...', 'Active' => true, 'CurrentSigner' => $this->getUser()]);
                $contractSigners = [];
                foreach ($contracts as $contract) {
                    $signers = $contract->getSigners();
                    foreach ($signers as $signer) {
                        if ($signer['user_id'] === $this->getUser()->getId() && $signer['signed'] === 'false') {
                            $contractSigners[] = $contract;
                            break 1; // use 2 for both foreach
                        }
                    }
                }
                return $this->render('contracts/index.html.twig', [
                    'contracts' => $contractSigners,
                ]);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $this->translator->translate($e->getMessage())]);
        }
    }

    /**
     * @Route("/get/contract/detail/{id}/edit", name="app_contract_detail", methods={"GET","POST"})
     * @throws ErrorException
     */
    public function contractDetail(Request $request, Contracts $contracts, ContractsRepository $contractsRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Contratos Editar")) {
                $form = $this->createForm(ContractsType::class, $contracts);
                $form->handleRequest($request);

                if ($form->isSubmitted() && $form->isValid()) {
                    $contractsRepository->add($contracts, true);
                    return $this->redirectToRoute('app_contracts_index', [], Response::HTTP_SEE_OTHER);
                }

                $teachersPositions = [];
                if (is_array($contracts->getTeacherPositions())) {
                    foreach ($contracts->getTeacherPositions() as $item) {
                        $positionName = $this->entityManager->getRepository(EmployeeTeacherPosition::class)->findOneBy(['id' => $item["positionId"]]);
                        $teachersPositions[] = [
                            'position_name' => $positionName,
                            'quantity_hours' => $item["quantityHours"],
                            'hourly_wage' => $item["hourlyWage"]
                        ];
                    }
                }

                return $this->renderForm('contracts/edit.html.twig', [
                    'contract' => $contracts,
                    'form' => $form,
                    'teacher_positions' => $teachersPositions,
                ]);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $this->translator->translate($e->getLine())]);
        }
    }

    /**
     * @Route("/get/commentaries/contract/detail/{id}", name="app_commentaries_contract_detail", methods={"GET"})
     * @throws ErrorException
     */
    public function getCommentariesContractDetail($id)
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Contratos Editar")) {
                $commentaries = $this->entityManager->getRepository(Contracts::class)->findOneBy(['id' => $id])->getContractCommentaries();
                return $this->renderForm('contracts/commentaries.html.twig', [
                    'commentaries' => $commentaries
                ]);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $this->translator->translate($e->getMessage())]);
        }
    }

    /**
     * @Route("/{userId}/new", name="app_contracts_new", methods={"GET", "POST"})
     * @throws ErrorException
     */
    public function newForm(ContractCatalogRepository $contractCatalogRepository, $userId): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Generar Contrato Empleado")) {
                return $this->render('contracts/new.html.twig', [
                    'contractUser' => $this->userRepository->findOneBy(['id' => $userId]),
                    'contracts' => $contractCatalogRepository->findBy(['Active' => true, 'Status' => 'Disponible']),
                    'signer_categories' => $this->signersCategoryRepository->findBy(['Active' => true]),
                    'disciplinary_fields' => $this->entityManager->getRepository(EmployeeTeacherDisciplinaryField::class)->findBy(['Active' => true]),
                    'teacher_positions' => $this->entityManager->getRepository(EmployeeTeacherPosition::class)->findBy(['Active' => true]),
                    'users' => $this->userRepository->findBy(['isVerified' => true]),
                ]);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $this->translator->translate($e->getMessage())]);
        }

    }

    /**
     * @Route("/sign", name="app_contracts_sign", methods={"GET", "POST"})
     */
    public function sign(Request $request, ContractsRepository $contractsRepository)
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Firmar Contratos")) {
                $contractId = $request->request->get('contractId');
                $contract = $contractsRepository->findOneBy(['id' => $contractId]);
                $signers = $contract->getSigners();
                $result = [];
                foreach ($signers as $signer) {
                    $currentDateTime = new DateTime("now", new DateTimeZone("America/Chihuahua"));
                    if ($signer['user_id'] === $this->getUser()->getId()) {
                        $signer['signed'] = 'true';
                        $signer['signed_datetime'] = $currentDateTime;
                        $nextTurn = intval($signer['sign_turn']) + 1;
                        foreach ($signers as $item) {
                            if (intval($item['sign_turn']) == $nextTurn) {
                                $contract->setCurrentSigner($this->entityManager->getRepository(User::class)->findOneBy(['id' => $item['user_id']]));
                                break;
                            } else {
                                $contract->setCurrentSigner(null);
                            }
                        }
                    }
                    $result[] = $signer;
                }
                $contract->setSigners($result);
                if ($contractsRepository->add($contract, true)) {
                    $this->addFlash('flash_success', 'Se ha firmado el contrato satisfactoriamente.');
                    return new JsonResponse(array('result' => 'Ok'), 200);
                }
                $this->addFlash('flash_alert', 'No se ha podido firmar el contrato.');
                return new JsonResponse(array('result' => 'Bad'), 500);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return new JsonResponse(array('result' => 'Error'), 500);
        }
    }

    /**
     * @Route("/{id}", name="app_contracts_show", methods={"GET"})
     */
    public function show(Contracts $contract)
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Detalle Contrato")) {
                $contractSigners = $contract->getSigners();
                $contractCommentaries = $contract->getContractCommentaries();
                $resultSigners = [];
                $resultCommentaries = [];
                $totalSigners = 0;
                $countSigned = 0;
                foreach ($contractSigners as $item) {
                    $totalSigners++;
                    if ($item['signed'] == 'true') {
                        $countSigned++;
                    }
                    $resultSigners[] = [
                        'id' => $item['id'],
                        'user' => $this->userRepository->findOneBy(['id' => $item['user_id']])->getUsername(),
                        'signer_category' => $this->signersCategoryRepository->findOneBy(['Name' => $item['signer_category_name']])->getName(),
                        'signed' => $item['signed'],
                        'signed_datetime' => $item['signed_datetime'],
                    ];
                }
                if (is_object($contractCommentaries)) {
                    foreach ($contractCommentaries as $item) {
                        $resultCommentaries[] = [
                            'user' => $item->getUser()->getUsername(),
                            'content' => $item->getContent(),
                            'post_date' => $item->getPostDate()->format('Y-m-d H:i:s'),
                        ];
                    }
                }

                return new JsonResponse(array(
                    'status' => 'Ok',
                    'contract_signers' => $resultSigners,
                    'total_signers' => $totalSigners,
                    'count_signed' => $countSigned,
                    'total_percent' => (($countSigned * 100) / $totalSigners),
                    'contract_commentaries' => $resultCommentaries),
                    200);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e]);
        }
    }

    /**
     * @Route("/add-commentary", name="app_contracts_add_commentary", methods={"POST"})
     */
    public function addCommentary(Request $request, ContractsRepository $contractsRepository, ContractCommentaryRepository $contractCommentaryRepository)
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Agregar Comentario Contratos")) {
                $dtz = new DateTimeZone("America/Chihuahua");
                $currentDateTime = new DateTime("now", $dtz);
                $contractId = $request->request->get('contractId');
                $commentaryContent = $request->request->get('commentaryContent');
                $contract = $contractsRepository->findOneBy(['id' => $contractId]);
                $contractCommentary = new ContractCommentary();
                $contractCommentary->setUser($this->getUser());
                $contractCommentary->setContract($contract);
                $contractCommentary->setContent($commentaryContent);
                $contractCommentary->setPostDate($currentDateTime);
                $contractCommentaryRepository->add($contractCommentary, true);
                return new JsonResponse(array('result' => 'Ok'), 200);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return new JsonResponse(array('result' => 'Error'), 200);
        }
    }

    /**
     * @Route("/view/and/generate/employee/contract/", name="app_view_and_generate_employee_contract", methods={"GET", "POST"})
     */
    public function generateAndViewContract(Request $request)
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Generar Contrato Empleado")) {
                $isForCheck = $request->request->get('isForCheck');
                $listTeachersArray = $request->request->get('listTeachersArray');
                $signersArray = $request->request->get('signersArray');
                $contractTypeId = $request->request->get('contractTypeId');
                $contractStartDate = $request->request->get('contractStartDate');
                $contractEndDate = $request->request->get('contractEndDate');
                $disciplinaryFieldId = $request->request->get('disciplinaryFieldId');
                $userId = $request->request->get('userId');
                $employeeId = $request->request->get('employeeId');
                return $this->contractServices->generateContract($isForCheck, $listTeachersArray, $signersArray, $contractTypeId, $contractStartDate, $contractEndDate, $disciplinaryFieldId, $userId, $employeeId);
                /*return new JsonResponse(array(
                    'result' => $result,
                ), 200);*/
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e]);
        }
    }

    /**
     * @Route("/generate/employee/contract/for/download/{contractId}", name="app_generate_employee_contract_for_download", methods={"GET", "POST"})
     */
    public function generateContractEmployeeForDownload($contractId)
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Generar Contrato Empleado")) {
                $contract = $this->entityManager->getRepository(Contracts::class)->findOneBy(['id' => $contractId]);

                $dompdf = $this->contractServices->generateDownloadContract($contract);
                return new JsonResponse(array(
                    'result' => $dompdf,
                ), 200);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e]);
        }
    }

}
