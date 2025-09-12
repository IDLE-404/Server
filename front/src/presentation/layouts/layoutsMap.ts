import type { ReactNode, FC } from "react";
import DefaultLayout from "./default/DefaultLayout";
import AdminLayout from "./admin/AdminLayout";

export type LayoutComponent = FC<{ children: ReactNode }>;

export const layouts: Record<string, LayoutComponent> = {
  default: DefaultLayout,
  admin: AdminLayout,
};