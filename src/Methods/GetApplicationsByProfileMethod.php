<?php

namespace App\Methods;

use App\Entity\Profile;
use App\Repository\ProfileRepository;
use Twig\Environment;

class GetApplicationsByProfileMethod
{

    private ProfileRepository $profileRepository;
    private Environment $twigEnv;

    public function __construct(ProfileRepository $profileRepository, Environment $twigEnv)
    {
        $this->profileRepository = $profileRepository;
        $this->twigEnv = $twigEnv;
    }

    /**
     * Gets all the available applications of each of the profiles that the user has
     * @param $userId
     * @return array
     */
    public function getAllApplicationsActiveByProfiles($userId): array
    {
        $profiles = $this->getAllProfilesByUser($userId);
        $applicationsArray = array();
        foreach ($profiles as $profile) {
            $applicationsByProfile = $profile->getApplications();
            foreach ($applicationsByProfile as $application) {
                if ($application->isActive()) {
                    $applicationsArray[] = [
                        'applicationName' => $application->getName(),
                        'applicationVisible' => $application->isVisible(),
                        'applicationPath' => $application->getPath(),
                        'applicationModuleName' => $application->getModule()->getName(),
                        'applicationModuleIcon' => $application->getModule()->getIcon(),
                        'applicationModuleActive' => $application->getModule()->isActive()
                    ];
                }
            }
        }
        $this->addGlobalVariableToTwig('apps', json_encode($this->deleteDuplicatesArray($applicationsArray)));
        return $this->deleteDuplicatesArray($applicationsArray);
    }

    /**
     * Gets all profiles by user
     * @param $userId
     * @return Profile[]
     */
    public function getAllProfilesByUser($userId): array
    {
        return $this->profileRepository->findByUserId($userId);
    }

    /**
     * Checks if current application is available for user (gets applcation name from controlller for each route or method)
     * @param $applicationName
     * @return bool
     */
    public function getApplicationPermission($applicationName): bool
    {
        $applicationsAvailableForUser = json_decode($this->twigEnv->getGlobals()['apps'], true);
        foreach ($applicationsAvailableForUser as $application) {
            if ($applicationName == $application['applicationName']) {
                return true;
            }
        }
        return false;
    }

    /**
     * Gets all modules available for current user
     * @return array|mixed
     */
    public function getAllModulesAvailableForUser()
    {
        $applicationsArray = json_decode($this->twigEnv->getGlobals()['apps'], true);
        $modules = array();
        foreach ($applicationsArray as $applicationModule) {
            $modules[] = [
                'moduleName' => $applicationModule['applicationModuleName'],
                'moduleIcon' => $applicationModule['applicationModuleIcon'],
                'moduleActive' => $applicationModule['applicationModuleActive'],
            ];
        }

        $this->addGlobalVariableToTwig('allModules', json_encode($this->deleteDuplicatesArray($modules)));
        return $this->deleteDuplicatesArray($modules);
    }

    /**
     * Delete duplicated objects from applications array
     * @param $array
     * @param bool $keep_key_assoc
     * @return array|mixed
     */
    public function deleteDuplicatesArray($array, bool $keep_key_assoc = false)
    {
        $duplicateKeys = array();
        $tmp = array();

        foreach ($array as $key => $val){
            // convert objects to arrays, in_array() does not support objects
            if (is_object($val))
                $val = (array)$val;

            if (!in_array($val, $tmp))
                $tmp[] = $val;
            else
                $duplicateKeys[] = $key;
        }

        foreach ($duplicateKeys as $key)
            unset($array[$key]);

        return $keep_key_assoc ? $array : array_values($array);
    }

    public function addGlobalVariableToTwig(string $name = null, string $value = null)
    {
        $this->twigEnv->addGlobal($name, $value);
    }

    public function checkIfIsInArray(array $array = null, string $app = null): bool
    {
        foreach ($array as $item) {
            if ($item->applicationName === $app) {
                return true;
            }
        }

        return false;
    }
}