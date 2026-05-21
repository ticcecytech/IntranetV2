<?php

namespace App\Controller\RestAPI\PublicServices;

use App\Methods\JsonResultFormat;
use App\Repository\NewspaperRepository;
use App\Services\SerializerService;
use DateTime;
use DateTimeZone;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/rest/api/services/newspaper")
 */
class NewspaperServiceController extends AbstractController
{
    private SerializerService $result;
    private JsonResultFormat $jsonResultFormat;

    public function __construct(JsonResultFormat $jsonResultFormat)
    {
        $this->result = new SerializerService();
        $this->jsonResultFormat = $jsonResultFormat;
    }

    /**
     * @Route("/", name="app_rest_api_services_newspaper_index", methods={"GET"})
     * @throws Exception
     */
    public function index(NewspaperRepository $newspaperRepository): JsonResponse
    {
        $expirationNewspapers = $newspaperRepository->findAllByDate();
        $newspapers = $newspaperRepository->findBy(["Active" => true, "Expiration" => false]);
        $array = array_merge($expirationNewspapers, $newspapers);
        $result = [];
        foreach ($array as $item) {
            //$images = [];
            /*foreach ($item->getNewspaperImages() as $img) {
                $images[] = [
                    'id' => $img->getId(),
                    'Name' => $img->getName(),
                    'DocumentBase64' => $img->getDocumentBase64(),
                    'DocumentServerRoute' => $img->getDocumentServerRoute(),
                    'PostDate' => $img->getPostDate(),
                    'Active' => $img->isActive(),
                ];
            }*/
            $result[] = [
                'id' => $item->getId(),
                'Title' => $item->getTitle(),
                'Content' => $item->getContent(),
                'Main' => $item->isMain(),
                'Expiration' => $item->isExpiration(),
                'ExpirationStartDate' => $item->getExpirationStartDate(),
                'ExpirationEndDate' => $item->getExpirationEndDate(),
                'Type' => $item->getType(),
                'RegisterDate' => $item->getRegisterDate(),
                'Active' => $item->isActive(),
                'User' => $item->getUser(),
                'MainImage' => $item->getMainImage(),
                //'NewspaperImages' => json_encode($item->getNewspaperImages())
            ];
        }
        //return $this->result->returnResult(null, null,$array);
        return $this->jsonResultFormat->returnResult("Ok", "Todos los registros.", $result);
    }

    /**
     * @Route("/{id}", name="app_rest_api_services_newspaper_show", methods={"GET"})
     * @throws Exception
     */
    public function show(NewspaperRepository $newspaperRepository, $id): JsonResponse
    {
        $data = $newspaperRepository->findOneBy(["id" => $id, "Active" => true]);
        if ($data->isExpiration()) {
            $currentDate = new DateTime("now", new DateTimeZone("America/Chihuahua"));
            if (!($data->getExpirationStartDate() <= $currentDate && $currentDate <= $data->getExpirationEndDate())) {
                return $this->result->returnResult("Ok", "La noticia no se encuentra disponible.", false);
            }
        }

        if (!is_object($data)) {
            return $this->result->returnResult("Ok", "No se ha encontrado información.", false);
        }

        $images = [];
        foreach ($data->getNewspaperImages() as $img) {
            $images[] = [
                'id' => $img->getId(),
                'Name' => $img->getName(),
                'DocumentBase64' => $img->getDocumentBase64(),
                'DocumentServerRoute' => $img->getDocumentServerRoute(),
                'PostDate' => $img->getPostDate(),
                'Active' => $img->isActive(),
            ];
        }

        $result = [
            'id' => $data->getId(),
            'Title' => $data->getTitle(),
            'Content' => $data->getContent(),
            'Main' => $data->isMain(),
            'Expiration' => $data->isExpiration(),
            'ExpirationStartDate' => $data->getExpirationStartDate(),
            'ExpirationEndDate' => $data->getExpirationEndDate(),
            'Type' => $data->getType(),
            'RegisterDate' => $data->getRegisterDate(),
            'Active' => $data->isActive(),
            'User' => $data->getUser(),
            'MainImage' => $data->getMainImage(),
            'NewspaperImages' => $images
        ];
        return $this->jsonResultFormat->returnResult("Ok", "Información noticia.", $result);
    }

    /**
    @Route("/alexa/{employee}", name="app_rest_api_alexa", methods={"GET"})
     */
    public function alexa(string $employee = null) {
        return $this->jsonResultFormat->returnResult("Ok", "Información noticia.", $employee);
    }
}