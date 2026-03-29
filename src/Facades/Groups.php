<?php

declare(strict_types=1);

namespace ZWS\Groups\SDK\Facades;

use Illuminate\Support\Facades\Facade;

use ZWS\Groups\SDK\SDKManager;

/**
 * Client Start
 * @method static \ZWS\Groups\SDK\Resources\Record[] clientRecords(array $filters = [], int $page = 1)
 * @method static \ZWS\Groups\SDK\Resources\Group[] clientGroups()
 * Client End
 * 
 * Group Client Start
 * @method static \ZWS\Groups\SDK\Resources\Client client(int $groupId, int $clientId)
 * @method static \ZWS\Groups\SDK\Resources\Client[] clients(int $groupId, array $filters = [], int $page = 1)
 * @method static \ZWS\Groups\SDK\Resources\ClientMember[] clientMembers(int $groupId, array $filters = [], int $page = 1)
 * @method static \ZWS\Groups\SDK\Resources\Response createClientMember(int $groupId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Response createClient(int $groupId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Response updateClient(int $groupId, int $clientId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Response updateClientMember(int $groupId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Response updateClientProjects(int $groupId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Response updateClientRole(int $groupId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Response leaveClientMember(int $groupId, int $memberId)
 * @method static \ZWS\Groups\SDK\Resources\Response removeClientMember(int $groupId, int $memberId)
 * @method static \ZWS\Groups\SDK\Resources\ClientMember clientMember(int $groupId, int $userId)
 * @method static \ZWS\Groups\SDK\Resources\Response deleteClient(int $groupId, int $clientId)
 * @method static \ZWS\Groups\SDK\Resources\Project[] clientProjects(int $groupId, int $clientId)
 * @method static \ZWS\Groups\SDK\Resources\Role[] clientRoles(int $groupId)
 * Group Client End
 * 
 * Colors Start
 * @method static \ZWS\Groups\SDK\Resources\Color color(int $groupId, int $colorId)
 * @method static \ZWS\Groups\SDK\Resources\Color[] colors(int $groupId)
 * @method static \ZWS\Groups\SDK\Resources\Color createColor(int $groupId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Response updateColor(int $groupId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Response deleteColor(int $groupId, int $colorId)
 * Colors End
 * 
 * Counts Start
 * @method static \ZWS\Groups\SDK\Resources\Count countEmployees()
 * @method static \ZWS\Groups\SDK\Resources\Count countGroups()
 * @method static \ZWS\Groups\SDK\Resources\Count countHours()
 * Counts End
 * 
 * Holidays Start
 * @method static \ZWS\Groups\SDK\Resources\Response createHoliday(int $groupId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Holiday holiday(int $groupId, int $holidayId)
 * @method static \ZWS\Groups\SDK\Resources\Holiday[] holidays($groupId, array $filters = [], int $page = 1)
 * @method static \ZWS\Groups\SDK\Resources\Response deleteGroupHoliday(int $groupId, int $recordId)
 * @method static \ZWS\Groups\SDK\Resources\Record memberHoliday(int $groupId, int $holidayId)
 * @method static \ZWS\Groups\SDK\Resources\Record[] memberHolidays($groupId, array $filters = [], int $page = 1)
 * @method static \ZWS\Groups\SDK\Resources\Response deleteHolidayMember(int $groupId, int $recordId)
 * Holidays End
 * 
 * Lockings Start
 * @method static \ZWS\Groups\SDK\Resources\Response createLocking(int $groupId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Response updateLocking(int $groupId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Locking locking(int $groupId, int $lockingId)
 * @method static \ZWS\Groups\SDK\Resources\Locking[] lockings($groupId, int $page = 1)
 * @method static \ZWS\Groups\SDK\Resources\Response deleteLocking(int $groupId, int $lockingId)
 * Lockings End
 * 
 * Medicals Start
 * @method static \ZWS\Groups\SDK\Resources\Response createMedical(int $groupId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Record medical(int $groupId, int $medicalId)
 * @method static \ZWS\Groups\SDK\Resources\Record[] medicals($groupId, array $filters = [], int $page = 1)
 * @method static \ZWS\Groups\SDK\Resources\Response updateMedical(int $groupId, int $medicalId, string $actionType)
 * @method static mixed approveMedical(int $groupId, int $medicalId)
 * @method static mixed disapproveMedical(int $groupId, int $medicalId)
 * @method static \ZWS\Groups\SDK\Resources\Response deleteMedical(int $groupId, int $medicalId)
 * Medicals End
 * 
 * Member Start
 * @method static \ZWS\Groups\SDK\Resources\Member member($int $groupId, int $memberId)
 * @method static \ZWS\Groups\SDK\Resources\Member[] members(int $groupId, array $filters = [], int $page)
 * @method static \ZWS\Groups\SDK\Resources\Response createMember(int $groupId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Response updateMember(int $groupId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Response updateMemberRole(int $groupId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Response deleteMember(int $groupId, int $memberId)
 * @method static \ZWS\Groups\SDK\Resources\Role[] memberRoles($groupId, array $filters = [], int $page = 1)
 * Member End
 * 
 * Monthly Quotas Start
 * @method static \ZWS\Groups\SDK\Resources\MonthlyQuotas monthlyQuotas(int $groupId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Response updateOrCreateMonthlyQuotas(int $groupId, array $data)
 * Monthly Quotas End
 * 
 * Projects Start
 * @method static \ZWS\Groups\SDK\Resources\Project project(int $groupId, int $projectId)
 * @method static \ZWS\Groups\SDK\Resources\Project[] projects($groupId, array $filters = [], int $page = 1)
 * @method static \ZWS\Groups\SDK\Resources\Client[] projectClients($groupId, int $projectId)
 * @method static \ZWS\Groups\SDK\Resources\Response createProject(int $groupId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Task[] projectTasks($groupId, int $projectId)
 * @method static \ZWS\Groups\SDK\Resources\User[] projectUsers($groupId, int $projectId)
 * @method static \ZWS\Groups\SDK\Resources\Template[] projectTemplates($groupId, int $projectId)
 * @method static \ZWS\Groups\SDK\Resources\Response updateProject(int $groupId, int $projectId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Response updateProjectClients(int $groupId, int $projectId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Response updateProjectTasks(int $groupId, int $projectId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Response updateProjectTemplates(int $groupId, int $projectId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Response updateProjectUsers(int $groupId, int $projectId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Response deleteProject(int $groupId, int $projectId)
 * Projects End
 * 
 * Record Start
 * @method static \ZWS\Groups\SDK\Resources\Record record(int $groupId, int $recordId)
 * @method static \ZWS\Groups\SDK\Resources\Record[] records(int $groupId, array $filters = [], int $page)
 * @method static \ZWS\Groups\SDK\Resources\Record recordsAggregate(int $groupId, array $filters = [])
 * @method static \ZWS\Groups\SDK\Resources\Resource updateRecord(int $groupId, int $recordId, string $actionType)
 * @method static \ZWS\Groups\SDK\Resources\Resource approveRecord(int $groupId, int $recordId)
 * @method static \ZWS\Groups\SDK\Resources\Resource disapproveRecord(int $groupId, int $recordId)
 * @method static \ZWS\Groups\SDK\Resources\Resource deleteRecord(int $groupId, int $recordId)
 * Record End
 * 
 * Reports Start
 * @method static \ZWS\Groups\SDK\Resources\Resource reportFields(int $groupId)
 * @method static \ZWS\Groups\SDK\Resources\Response reportGenerate(int $groupId, array $data)
 * Reports End
 * 
 * Roles Start
 * @method static \ZWS\Groups\SDK\Resources\Role role(int $groupId, int $roleId)
 * @method static \ZWS\Groups\SDK\Resources\Role[] roles($groupId, array $filters = [], int $page = 1)
 * @method static array rolePermissions(int $groupId, int $roleId)
 * @method static \ZWS\Groups\SDK\Resources\Response createRole(int $groupId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Resource updateRole(int $groupId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Permission[] groupPermissions($groupId, array $filters = [], int $page = 1)
 * @method static \ZWS\Groups\SDK\Resources\Resource updateRolePermissions(int $groupId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Response deleteRole(int $groupId, int $roleId)
 * Roles End
 * 
 * Group Start
 * @method static array groups()
 * @method static void deleteGroup(int $groupId)
 * @method static \ZWS\Groups\SDK\Resources\Group group(int $groupId)
 * @method static \ZWS\Groups\SDK\Resources\Group[] groups()
 * @method static \ZWS\Groups\SDK\Resources\GroupMount mountGroup(int $groupId)
 * @method static \ZWS\Groups\SDK\Resources\Response setCurrentGroup(int $groupId)
 * @method static \ZWS\Groups\SDK\Resources\Group createGroup(array $data, bool $wait = true)
 * @method static \ZWS\Groups\SDK\Resources\Response updateGroup(int $groupId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Response updateGroupDetails(int $groupId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Response updateGroupSettings(int $groupId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Response transferGroup(int $groupId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Response deleteGroup(int $groupId)
 * Group End
 * 
 * Tasks Start
 * @method static \ZWS\Groups\SDK\Resources\Task task(int $groupId, int $taskId)
 * @method static \ZWS\Groups\SDK\Resources\Tasks[] tasks($groupId, array $filters = [], int $page = 1)
 * @method static \ZWS\Groups\SDK\Resources\Response createProjectTask(int $groupId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Project[] taskProjects($groupId, int $taskId)
 * @method static \ZWS\Groups\SDK\Resources\Response updateTask(int $groupId, int $taskId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Response updateTaskProjects(int $groupId, int $taskId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Response deleteTask(int $groupId, int $taskId)
 * Tasks End
 * 
 * Templates Start
 * @method static \ZWS\Groups\SDK\Resources\Template template(int $groupId, int $templateId)
 * @method static \ZWS\Groups\SDK\Resources\Template[] templates($groupId, array $filters = [], int $page = 1)
 * @method static \ZWS\Groups\SDK\Resources\Response createProjectTemplate(int $groupId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Project[] templateProjects($groupId, int $templateId)
 * @method static \ZWS\Groups\SDK\Resources\Response updateTemplate(int $groupId, int $templateId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Response updateTemplateProjects(int $groupId, int $templateId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Response deleteTemplate(int $groupId, int $templateId)
 * Templates End
 * 
 * Vacations Start
 * @method static \ZWS\Groups\SDK\Resources\Response createVacation(int $groupId, array $data)
 * @method static \ZWS\Groups\SDK\Resources\Record vacation(int $groupId, int $vacationId)
 * @method static \ZWS\Groups\SDK\Resources\Record[] vacations($groupId, array $filters = [], int $page = 1)
 * @method static \ZWS\Groups\SDK\Resources\Response updateVacation(int $groupId, int $vacationId, string $actionType)
 * @method static \ZWS\Groups\SDK\Resources\Response approveVacation(int $groupId, int $vacationId)
 * @method static \ZWS\Groups\SDK\Resources\Response disapproveVacation(int $groupId, int $vacationId)
 * @method static \ZWS\Groups\SDK\Resources\Response deleteVacation(int $groupId, int $vacationId)
 * Vacations End
 * 
 * Invitations Start
 * @method static \ZWS\Groups\SDK\Resources\Invitation acceptMemberInvitation(int $invitationId) 
 * @method static \ZWS\Groups\SDK\Resources\Response deleteMemberInvitation(int $invitationId)
 * @method static \ZWS\Groups\SDK\Resources\invitation acceptClientInvitation(int $invitationId)
 * @method static \ZWS\Groups\SDK\Resources\Response deleteClientInvitation(int $invitationId)
 * Invitations End
 * 
 * @method static \ZWS\Groups\SDK\Resources\User user()
 * @method static mixed get(string $uri)
 * @method static mixed post(string $uri, array $payload = [])
 * @method static mixed put(string $uri, array $payload = [])
 * @method static mixed delete(string $uri, array $payload = [])
 */
class Groups extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return SDKManager::class;
    }
}