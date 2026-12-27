import ImpersonationController from './ImpersonationController'
import DashboardController from './DashboardController'
import PostManagementController from './PostManagementController'
import CategoryController from './CategoryController'
import ModerationController from './ModerationController'
import CommentManagementController from './CommentManagementController'
import BannedWordController from './BannedWordController'
import SiteSettingController from './SiteSettingController'
import ActivityLogController from './ActivityLogController'
import ExceptionLogController from './ExceptionLogController'
import AnnouncementController from './AnnouncementController'
import ContactMessageController from './ContactMessageController'
import UserController from './UserController'
const Admin = {
    ImpersonationController: Object.assign(ImpersonationController, ImpersonationController),
DashboardController: Object.assign(DashboardController, DashboardController),
PostManagementController: Object.assign(PostManagementController, PostManagementController),
CategoryController: Object.assign(CategoryController, CategoryController),
ModerationController: Object.assign(ModerationController, ModerationController),
CommentManagementController: Object.assign(CommentManagementController, CommentManagementController),
BannedWordController: Object.assign(BannedWordController, BannedWordController),
SiteSettingController: Object.assign(SiteSettingController, SiteSettingController),
ActivityLogController: Object.assign(ActivityLogController, ActivityLogController),
ExceptionLogController: Object.assign(ExceptionLogController, ExceptionLogController),
AnnouncementController: Object.assign(AnnouncementController, AnnouncementController),
ContactMessageController: Object.assign(ContactMessageController, ContactMessageController),
UserController: Object.assign(UserController, UserController),
}

export default Admin