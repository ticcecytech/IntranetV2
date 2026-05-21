<?php

namespace App\Controller\RestAPI\PublicServices;

use App\Methods\JsonResultFormat;
use App\Repository\EmployeeTeacherSwapRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/rest/api/services/employee/teacher/swaps")
 */
class EmployeeTeacherSwapServiceController extends AbstractController
{
    private $result;

    public function __construct()
    {
        $this->result = new JsonResultFormat();
    }

    /**
     * @Route("/", name="app_rest_api_services_employee_teacher_swaps_index", methods={"GET"})
     */
    public function index(EmployeeTeacherSwapRepository $employeeTeacherSwapRepository): JsonResponse
    {
        $swaps = $employeeTeacherSwapRepository->findBy(['Active' => 1]);
        if (is_null($swaps)) {
            return $this->result->returnResult("Ok", "No se ha encontrado información.", false);
        }
        $result = array();
        foreach ($swaps as $swap) {
            $result[] = [
                'id' => $swap->getId(),
                'request_date' => $swap->getRequestDate()->format('Y-m-d'),
                'active' => $swap->isActive(),
                'status' => $swap->getStatus(),
                'desired_start_date' => $swap->getDesiredStartDate()->format('Y-m-d'),
                'invoice_number' => $swap->getInvoiceNumber(),
                'employee_name' => $swap->getEmployee()->getName(),
                'employee_lastname' => $swap->getEmployee()->getLastname(),
                'employee_mlastname' => $swap->getEmployee()->getMlastname(),
                'school_origin' => $swap->getSchoolOrigin()->getName(),
                'school_destination' => $swap->getSchoolDestination()->getName(),
            ];
        }
        return $this->result->returnResult("Ok", "Todos los registros.", $result);
    }

    /**
     * @Route("/{id}", name="app_rest_api_services_employee_teacher_swaps_show", methods={"GET"})
     */
    public function show(EmployeeTeacherSwapRepository $employeeTeacherSwapRepository, $id): JsonResponse
    {
        $swap = $employeeTeacherSwapRepository->findOneBy(['id' => $id, 'Active' => 1]);
        if (!is_object($swap)) {
            return $this->result->returnResult("Ok", "No se ha encontrado información.", false);
        }
        $commentaries = array();

        foreach ($swap->getEmployeeTeacherSwapCommentaries() as $commentary) {
            $commentaries[] = [
                'id' => $commentary->getId(),
                'request_date' => $commentary->getPostDate()->format('Y-m-d H:i:s'),
                'content' => $commentary->getContent(),
                'user' => $commentary->getUser()->getEmail(),
            ];
        }

        $result = [
            'id' => $swap->getId(),
            'request_date' => $swap->getRequestDate()->format('Y-m-d'),
            'active' => $swap->isActive(),
            'status' => $swap->getStatus(),
            'desired_start_date' => $swap->getDesiredStartDate()->format('Y-m-d'),
            'invoice_number' => $swap->getInvoiceNumber(),
            'employee_name' => $swap->getEmployee()->getName(),
            'employee_lastname' => $swap->getEmployee()->getLastname(),
            'employee_mlastname' => $swap->getEmployee()->getMlastname(),
            'school_origin' => $swap->getSchoolOrigin()->getName(),
            'school_destination' => $swap->getSchoolDestination()->getName(),
            'commentaries' => $commentaries
        ];
        return $this->result->returnResult("Ok", "Todos los registros.", $result);
    }
}