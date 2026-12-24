import DashboardController from './DashboardController'
import PostManagementController from './PostManagementController'
import CategoryController from './CategoryController'
import ModerationController from './ModerationController'
import CommentManagementController from './CommentManagementController'
import SiteSettingController from './SiteSettingController'
import ActivityLogController from './ActivityLogController'
import ExceptionLogController from './ExceptionLogController'
import AnnouncementController from './AnnouncementController'
import ContactMessageController from './ContactMessageController'
const Admin = {
    DashboardController: Object.assign(DashboardController, DashboardController),
PostManagementController: Object.assign(PostManagementController, PostManagementController),
CategoryController: Object.assign(CategoryController, CategoryController),
ModerationController: Object.assign(ModerationController, ModerationController),
CommentManagementController: Object.assign(CommentManagementController, CommentManagementController),
SiteSettingController: Object.assign(SiteSettingController, SiteSettingController),
ActivityLogController: Object.assign(ActivityLogController, ActivityLogController),
ExceptionLogController: Object.assign(ExceptionLogController, ExceptionLogController),
AnnouncementController: Object.assign(AnnouncementController, AnnouncementController),
ContactMessageController: Object.assign(ContactMessageController, ContactMessageController),
}

export default Admin