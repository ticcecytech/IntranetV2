<?php

namespace App\Controller;

use App\Entity\Contracts;
use App\Entity\Employee;
use App\Form\EmployeeType;
use App\Methods\GetApplicationsByProfileMethod;
use App\Repository\ContractCatalogRepository;
use App\Repository\ContractsRepository;
use App\Repository\EmployeeRepository;
use App\Repository\PersonPropertiesCatalogRepository;
use App\Repository\SignersCategoryRepository;
use App\Repository\UserRepository;
use Dompdf\Dompdf;
use Dompdf\Options;
use Exception;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/intranet/employee")
 */
class EmployeeController extends AbstractController
{
    private GetApplicationsByProfileMethod $applicationsByProfile;
    private ContractCatalogRepository $contractCatalogRepository;
    private UserRepository $userRepository;
    private SignersCategoryRepository $signersCategoryRepository;

    public function __construct(GetApplicationsByProfileMethod $applicationsByProfile, ContractCatalogRepository $contractCatalogRepository, UserRepository $userRepository, SignersCategoryRepository $signersCategoryRepository)
    {
        $this->applicationsByProfile = $applicationsByProfile;
        $this->contractCatalogRepository = $contractCatalogRepository;
        $this->userRepository = $userRepository;
        $this->signersCategoryRepository = $signersCategoryRepository;
    }

    public function setPermissions()
    {
        $this->applicationsByProfile->getAllApplicationsActiveByProfiles($this->getUser()->getId());
        $this->applicationsByProfile->getAllModulesAvailableForUser();
    }

    /**
     * @Route("/", name="app_employee_index", methods={"GET"})
     */
    public function index(Request $request, EmployeeRepository $employeeRepository, PaginatorInterface $paginator): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Empleados")) {
                $query = $employeeRepository->getAllEmployees();

                $pagination = $paginator->paginate(
                    $query,
                    $request->query->getInt('page', 1),
                    10
                );
                return $this->render('employee/index.html.twig', [
                    'employees' => $pagination,
                    'contracts' => $this->contractCatalogRepository->findBy(['Active' => true, 'Status' => 'Disponible']),
                    'signer_categories' => $this->signersCategoryRepository->findBy(['Active' => true]),
                    'users' => $this->userRepository->findBy(['isVerified' => true]),
                ]);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e->getMessage()]);
        }
    }

    /**
     * @Route("/new", name="app_employee_new", methods={"GET", "POST"})
     */
    public function new(Request $request, EmployeeRepository $employeeRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Empleados Agregar")) {
                $employee = new Employee();
                $form = $this->createForm(EmployeeType::class, $employee);
                $form->handleRequest($request);

                if ($form->isSubmitted() && $form->isValid()) {
                    if (is_object($employeeRepository->findOneBy(['EmployeeNumber' => $employee->getEmployeeNumber()]))) {
                        $this->addFlash('flash_alert', 'Ya existe un empleado con el número ' . $employee->getEmployeeNumber());
                    } else {
                        $photograph = $form->get('Photograph')->getData();
                        if (null === $photograph) {
                            $employee->setPhotograph(null);
                        }

                        //$strm = fopen($this->file,'rb');
                        $strm = fopen($photograph->getRealPath(),'rb');
                        $employee->setPhotograph(stream_get_contents($strm));

                        $employee->setSchedule($request->request->get('scheduleStart') . " a " . $request->request->get('scheduleEnd'));
                        $employeeRepository->add($employee, true);
                        return $this->redirectToRoute('app_employee_index', [], Response::HTTP_SEE_OTHER);
                    }

                }

                return $this->renderForm('employee/new.html.twig', [
                    'employee' => $employee,
                    'form' => $form,
                ]);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e->getMessage()]);
        }
    }

    /**
     * @Route("/{id}", name="app_employee_show", methods={"GET"})
     */
    public function show(Employee $employee): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Empleados Detalle")) {
                $employee->setPhotograph("data:image/png;base64, " . base64_encode(stream_get_contents($employee->getPhotograph())));
                return $this->render('employee/show.html.twig', [
                    'employee' => $employee,
                ]);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e->getMessage()]);
        }
    }

    /**
     * @Route("/{id}/edit", name="app_employee_edit", methods={"GET", "POST"})
     */
    public function edit(Request $request, Employee $employee, EmployeeRepository $employeeRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Empleados Editar")) {
                $form = $this->createForm(EmployeeType::class, $employee);
                $form->handleRequest($request);

                if ($form->isSubmitted() && $form->isValid()) {
                    $photograph = $form->get('Photograph')->getData();
                    if (null === $photograph) {
                        $employee->setPhotograph(null);
                    }

                    $strm = fopen($photograph->getRealPath(),'rb');
                    $employee->setPhotograph(stream_get_contents($strm));

                    $employee->setSchedule($request->request->get('scheduleStart') . " a " . $request->request->get('scheduleEnd'));
                    $employeeRepository->add($employee, true);

                    return $this->redirectToRoute('app_employee_index', [], Response::HTTP_SEE_OTHER);
                }

                return $this->renderForm('employee/edit.html.twig', [
                    'employee' => $employee,
                    'form' => $form,
                ]);

            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e->getMessage()]);
        }
    }

    /**
     * @Route("/{id}", name="app_employee_delete", methods={"POST"})
     */
    public function delete(Request $request, Employee $employee, EmployeeRepository $employeeRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Empleados Eliminar")) {
                if (is_object($employee->getDepartment()) || is_object($employee->getJobPosition())) {
                    $this->addFlash('relation_exists', 'No se puede eliminar al empleado ' . $employee->getName() . ' ' . $employee->getLastname() . ' debido a que tiene una relación con una o varias aplicaciones.');
                } else {
                    if ($this->isCsrfTokenValid('delete' . $employee->getId(), $request->request->get('_token'))) {
                        $employeeRepository->remove($employee, true);
                    }
                }

                return $this->redirectToRoute('app_employee_index', [], Response::HTTP_SEE_OTHER);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e->getMessage()]);
        }
    }
    /**
     * @Route("/check/employee/email", name="app_get_employee", methods={"GET","POST"})
     */
    public function verifyEmployeeWithEmail(Request $request, EmployeeRepository $employeeRepository): JsonResponse
    {
        $email = $request->request->get('email');
        $employee = $employeeRepository->findOneBy(['InstitutionalEmail' => $email]);

        if (is_object($employee)) {
            $resultArray = [
              'name' => $employee->getName(),
              'lastname' => $employee->getLastname(),
              'mlastname' => $employee->getMlastname(),
              'employee_number' => $employee->getEmployeeNumber(),
            ];
            return new JsonResponse(array('status' => 'Ok', 'message' => 'Si es empleado', 'result' => $resultArray), 200);
        }

        return new JsonResponse(array('status' => 'Ok', 'message' => 'No se han encontrado datos del empleado', 'result' => false), 200);
    }
}
